<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderNumberService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function index(\Illuminate\Http\Request $request): JsonResponse
    {
        $perPage = max(1, min((int) $request->integer('per_page', 20), 100));
        $status = trim((string) $request->query('status', ''));
        $q = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($nested) use ($q): void {
                    $nested->where('order_number', 'like', "%{$q}%")
                        ->orWhere('currency', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json($orders);
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::query()->findOrFail($id);
        $items = DB::table('order_items')->where('order_id', $order->id)->get();

        return response()->json([
            'order' => $order,
            'items' => $items,
        ]);
    }

    public function store(StoreOrderRequest $request, OrderNumberService $orderNumberService): JsonResponse
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($data, $orderNumberService): Order {
            $subtotal = 0.0;
            foreach ($data['items'] as $item) {
                $linePrice = (float) ($item['price'] ?? DB::table('products')->where('id', $item['product_id'])->value('price') ?? 0);
                $subtotal += $linePrice * (int) $item['quantity'];
            }

            $discount = 0.0;
            $couponId = null;
            if (! empty($data['coupon_code'])) {
                $coupon = DB::table('coupons')
                    ->where('code', $data['coupon_code'])
                    ->where('is_active', true)
                    ->first();

                if ($coupon !== null) {
                    $couponId = $coupon->id;
                    $discount = $coupon->type === 'percent'
                        ? $subtotal * ((float) $coupon->value / 100)
                        : min($subtotal, (float) $coupon->value);
                }
            }

            $shipping = (float) ($data['shipping'] ?? 0);
            $tax = (float) ($data['tax'] ?? 0);
            $total = max(0, $subtotal - $discount + $shipping + $tax);

            $order = Order::query()->create([
                'user_id' => $data['user_id'] ?? null,
                'customer_id' => $data['customer_id'] ?? null,
                'address_id' => $data['address_id'] ?? null,
                'order_number' => $orderNumberService->generate(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping' => $shipping,
                'tax' => $tax,
                'total' => $total,
                'currency' => strtoupper((string) ($data['currency'] ?? 'USD')),
                'coupon_id' => $couponId,
                'status' => 'pending',
                'payment_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($data['items'] as $item) {
                $unitPrice = (float) ($item['price'] ?? DB::table('products')->where('id', $item['product_id'])->value('price') ?? 0);

                DB::table('order_items')->insert([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'] ?? null,
                    'quantity' => (int) $item['quantity'],
                    'price' => $unitPrice,
                ]);

                DB::table('inventory')
                    ->where('product_id', $item['product_id'])
                    ->when(! empty($item['variant_id']), fn ($query) => $query->where('variant_id', $item['variant_id']))
                    ->decrement('quantity', (int) $item['quantity']);
            }

            DB::table('order_events')->insert([
                'order_id' => $order->id,
                'event_type' => 'order_created',
                'data' => json_encode(['source' => 'manual_admin'], JSON_THROW_ON_ERROR),
                'created_at' => now(),
            ]);

            return $order;
        });

        return response()->json($order, 201);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, int $id): JsonResponse
    {
        $order = Order::query()->findOrFail($id);
        $data = $request->validated();
        $order->update([
            'status' => $data['status'],
            'payment_status' => $data['payment_status'] ?? $order->payment_status,
            'updated_at' => now(),
        ]);

        DB::table('order_events')->insert([
            'order_id' => $order->id,
            'event_type' => 'status_changed',
            'data' => json_encode(['status' => $order->status, 'payment_status' => $order->payment_status], JSON_THROW_ON_ERROR),
            'created_at' => now(),
        ]);

        return response()->json($order->fresh());
    }

    public function cancel(int $id): JsonResponse
    {
        $order = Order::query()->findOrFail($id);
        if (in_array($order->status, ['cancelled', 'returned'], true)) {
            return response()->json(['message' => 'Order already closed.'], 422);
        }

        DB::transaction(function () use ($order): void {
            $items = DB::table('order_items')->where('order_id', $order->id)->get();
            foreach ($items as $item) {
                DB::table('inventory')
                    ->where('product_id', $item->product_id)
                    ->when($item->variant_id !== null, fn ($query) => $query->where('variant_id', $item->variant_id))
                    ->increment('quantity', (int) $item->quantity);
            }

            $order->update(['status' => 'cancelled', 'updated_at' => now()]);
        });

        return response()->json(['message' => 'Order cancelled.']);
    }
}

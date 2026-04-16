<?php
namespace App\Http\Controllers;
use App\Http\Requests\ApplyCouponRequest;
use App\Http\Requests\StoreCouponRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class CouponController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min((int) $request->integer('per_page', 20), 100));
        $q = trim((string) $request->query('q', ''));

        $items = DB::table('coupons')
            ->when($q !== '', fn ($query) => $query->where('code', 'like', "%{$q}%"))
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json($items);
    }

    public function store(StoreCouponRequest $request): JsonResponse
    {
        $data = $request->validated();
        $id = DB::table('coupons')->insertGetId([
            'code' => strtoupper($data['code']),
            'type' => $data['type'],
            'value' => $data['value'],
            'min_order' => $data['min_order'] ?? null,
            'usage_limit' => $data['usage_limit'] ?? null,
            'used_count' => 0,
            'is_active' => (bool) ($data['is_active'] ?? true),
            'starts_at' => $data['starts_at'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('coupons')->where('id', $id)->first(), 201);
    }

    public function apply(ApplyCouponRequest $request): JsonResponse
    {
        $data = $request->validated();
        $subtotal = (float) $data['subtotal'];

        $coupon = DB::table('coupons')
            ->where('code', strtoupper($data['code']))
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->first();

        if ($coupon === null) {
            return response()->json(['message' => 'Coupon is invalid or expired.'], 422);
        }

        if ($coupon->min_order !== null && $subtotal < (float) $coupon->min_order) {
            return response()->json(['message' => 'Minimum order not reached.'], 422);
        }

        if ($coupon->usage_limit !== null && (int) $coupon->used_count >= (int) $coupon->usage_limit) {
            return response()->json(['message' => 'Coupon usage limit reached.'], 422);
        }

        $discount = $coupon->type === 'percent'
            ? $subtotal * ((float) $coupon->value / 100)
            : min($subtotal, (float) $coupon->value);

        if (! empty($data['order_id']) || ! empty($data['user_id']) || ! empty($data['customer_id'])) {
            DB::table('coupon_usages')->insert([
                'coupon_id' => $coupon->id,
                'order_id' => $data['order_id'] ?? null,
                'user_id' => $data['user_id'] ?? null,
                'customer_id' => $data['customer_id'] ?? null,
                'used_at' => now(),
            ]);
            DB::table('coupons')->where('id', $coupon->id)->increment('used_count');
        }

        return response()->json([
            'coupon' => $coupon,
            'discount' => round($discount, 2),
            'final_total' => round(max(0, $subtotal - $discount), 2),
        ]);
    }

    public function toggle(int $id): JsonResponse
    {
        $coupon = DB::table('coupons')->where('id', $id)->first();
        if ($coupon === null) {
            return response()->json(['message' => 'Coupon not found.'], 404);
        }

        DB::table('coupons')->where('id', $id)->update([
            'is_active' => ! (bool) $coupon->is_active,
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('coupons')->where('id', $id)->first());
    }

    public function destroy(int $id): JsonResponse
    {
        DB::table('coupons')->where('id', $id)->delete();

        return response()->json(['message' => 'Coupon deleted.']);
    }
}

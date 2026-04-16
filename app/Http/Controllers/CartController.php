<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** Get or create the cart for the authenticated user */
    private function getOrCreateCart(Request $request): Cart
    {
        $userId = $request->user()?->id;

        if (! $userId) {
            abort(401, 'Authentication required.');
        }

        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    public function getCart(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);

        $items = CartItem::where('cart_id', $cart->id)
            ->with(['product:id,name,slug,price,type', 'product.images' => fn ($q) => $q->where('is_primary', true)])
            ->get()
            ->map(function (CartItem $item) {
                $product = $item->product;
                return [
                    'id'         => $item->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'quantity'   => $item->quantity,
                    'product'    => [
                        'id'     => $product?->id,
                        'name'   => $product?->name,
                        'slug'   => $product?->slug,
                        'price'  => (float) ($product?->price ?? 0),
                        'images' => $product?->images ?? [],
                    ],
                ];
            });

        return response()->json(['data' => $items]);
    }

    public function addItem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer'],
            'quantity'   => ['nullable', 'integer', 'min:1'],
        ]);

        $cart     = $this->getOrCreateCart($request);
        $qty      = max(1, (int) ($data['quantity'] ?? 1));
        $variantId = $data['variant_id'] ?? null;

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $data['product_id'])
            ->where('variant_id', $variantId)
            ->first();

        if ($existing) {
            $existing->update(['quantity' => $existing->quantity + $qty]);
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $data['product_id'],
                'variant_id' => $variantId,
                'quantity'   => $qty,
            ]);
        }

        return $this->getCart($request);
    }

    public function updateItem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'item_id'  => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $cart = $this->getOrCreateCart($request);
        $item = CartItem::where('id', $data['item_id'])
            ->where('cart_id', $cart->id)
            ->firstOrFail();

        if ($data['quantity'] === 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $data['quantity']]);
        }

        return $this->getCart($request);
    }

    public function removeItem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer'],
        ]);

        $cart = $this->getOrCreateCart($request);
        CartItem::where('id', $data['item_id'])
            ->where('cart_id', $cart->id)
            ->delete();

        return $this->getCart($request);
    }

    public function clearCart(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        CartItem::where('cart_id', $cart->id)->delete();

        return response()->json(['data' => []]);
    }
}

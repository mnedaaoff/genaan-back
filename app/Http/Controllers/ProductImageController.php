<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function store(Request $request, int $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'url'        => ['nullable', 'string'],
            'image'      => ['nullable', 'file', 'image', 'max:5120'],
            'is_primary' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        // Handle file upload or URL
        $url = $data['url'] ?? null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $url  = Storage::url($path);
        }

        if (! $url) {
            return response()->json(['message' => 'No image provided.'], 422);
        }

        $isPrimary = (bool) ($data['is_primary'] ?? false);

        // Demote other primary images
        if ($isPrimary) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        }

        // If this is the first image, make it primary
        if (ProductImage::where('product_id', $product->id)->count() === 0) {
            $isPrimary = true;
        }

        $image = ProductImage::create([
            'product_id' => $product->id,
            'url'        => $url,
            'is_primary' => $isPrimary,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return response()->json(['data' => $image], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $image = ProductImage::findOrFail($id);

        // If deleting primary image, promote next one
        if ($image->is_primary) {
            $next = ProductImage::where('product_id', $image->product_id)
                ->where('id', '!=', $id)
                ->orderBy('sort_order')
                ->first();
            if ($next) {
                $next->update(['is_primary' => true]);
            }
        }

        // Delete from storage if stored locally
        if (str_starts_with($image->url, '/storage/')) {
            $path = str_replace('/storage/', '', $image->url);
            Storage::disk('public')->delete($path);
        }

        $image->delete();

        return response()->json(['message' => 'Image deleted.']);
    }
}

<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min((int) $request->integer('per_page', 20), 100));
        $q = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->with('category:id,name')
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($nested) use ($q): void {
                    $nested->where('name', 'like', "%{$q}%")
                        ->orWhere('scientific_name', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', (int) $request->integer('category_id')))
            ->when($request->filled('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json($products);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::query()
            ->with('category:id,name')
            ->findOrFail($id);

        return response()->json($product);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? true);
        $data['slug'] = $data['slug'] ?? str($data['name'])->slug()->toString();
        $data['created_at'] = now();
        $data['updated_at'] = now();

        $product = Product::query()->create($data);

        return response()->json($product, 201);
    }

    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $product = Product::query()->findOrFail($id);
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? $product->is_active ?? true);
        $data['slug'] = $data['slug'] ?? str($data['name'])->slug()->toString();
        $data['updated_at'] = now();

        $product->update($data);

        return response()->json($product->fresh('category:id,name'));
    }

    public function destroy(int $id): JsonResponse
    {
        $product = Product::query()->findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Product deleted.']);
    }

    public function search(Request $request): JsonResponse
    {
        $request->merge(['q' => trim((string) $request->query('q', ''))]);

        return $this->index($request);
    }

    public function filterByCategory(int $categoryId): JsonResponse
    {
        $products = Product::query()
            ->where('category_id', $categoryId)
            ->with('category:id,name')
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json($products);
    }

    public function filterByType(string $type): JsonResponse
    {
        if (! in_array($type, Product::TYPES, true)) {
            return response()->json(['message' => 'Invalid type.'], 422);
        }

        $products = Product::query()
            ->where('type', $type)
            ->with('category:id,name')
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json($products);
    }

    public function recommended(): JsonResponse
    {
        $items = Product::query()
            ->where('is_active', true)
            ->orderByDesc('rating_avg')
            ->orderBy('price')
            ->limit(10)
            ->get();

        return response()->json($items);
    }
}

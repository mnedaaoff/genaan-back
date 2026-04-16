<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductManagementController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $products = \Illuminate\Support\Facades\DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->leftJoin('inventory as i', 'i.product_id', '=', 'p.id')
            ->selectRaw('p.id, p.name, p.price, p.is_active, p.type, p.sku, p.compare_at_price, c.name as category_name, COALESCE(SUM(i.quantity),0) as stock_quantity')
            ->when($q !== '', fn ($query) => $query->where('p.name', 'like', "%{$q}%"))
            ->groupBy('p.id', 'p.name', 'p.price', 'p.is_active', 'p.type', 'p.sku', 'p.compare_at_price', 'c.name')
            ->orderByDesc('p.id')
            ->paginate(15)
            ->withQueryString();

        $threshold = (int) (\Illuminate\Support\Facades\DB::table('settings')->where('key', 'stock_alert_threshold')->value('value') ?? 20);
        $lowStockCount = \Illuminate\Support\Facades\DB::table('inventory')->where('quantity', '<=', $threshold)->count();
        $inventoryValue = \Illuminate\Support\Facades\DB::table('inventory as i')
            ->join('products as p', 'p.id', '=', 'i.product_id')
            ->selectRaw('COALESCE(SUM(i.quantity * p.price),0) as total')
            ->value('total');

        return view('admin.products.index', compact('products', 'q', 'threshold', 'lowStockCount', 'inventoryValue'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'types' => Product::TYPES,
            'action' => route('admin.products.store'),
            'method' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        Product::query()->create($data);

        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'types' => Product::TYPES,
            'action' => route('admin.products.update', $product),
            'method' => 'PUT',
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedData($request);
        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'category_name' => ['nullable', 'string', 'max:150'],
            'name' => ['required', 'string', 'max:200'],
            'scientific_name' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'type' => ['required', 'in:'.implode(',', Product::TYPES)],
            'rating_avg' => ['nullable', 'numeric', 'between:0,5'],
            'sku' => ['nullable', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:220'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (empty($data['category_id'] ?? null)) {
            $name = trim((string) ($data['category_name'] ?? ''));
            if ($name !== '') {
                $category = Category::query()->firstOrCreate(['name' => $name]);
                $data['category_id'] = $category->id;
            }
        }

        unset($data['category_name']);
        $data['slug'] = $data['slug'] ?? str($data['name'])->slug()->toString();
        $data['updated_at'] = now();
        if (! isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        return $data;
    }
}

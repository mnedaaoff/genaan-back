@extends('admin.layout', [
    'title'          => ($product->exists ? 'Edit' : 'Add') . ' Product — Gardentic Admin',
    'searchPlaceholder' => 'Search products...',
])

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
    <a href="{{ route('admin.products.index') }}" class="hover:text-brand font-medium transition-colors">Products</a>
    <span class="material-symbols-outlined" style="font-size:16px">chevron_right</span>
    <span class="font-semibold text-gray-700">{{ $product->exists ? 'Edit Product' : 'Add New Product' }}</span>
</div>

<div class="max-w-4xl mx-auto">
    <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-[#edf0eb]">

        <div class="mb-7">
            <h2 class="text-xl font-extrabold text-[#0f4b2f] font-header">
                {{ $product->exists ? 'Edit Product' : 'Add New Product' }}
            </h2>
            <p class="text-sm text-gray-400 mt-1">Maintain catalog consistency with accurate product data.</p>
        </div>

        <form method="POST" action="{{ $action }}" class="space-y-6">
            @csrf
            @if($method !== 'POST') @method($method) @endif

            {{-- Name + Scientific Name --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">Product Name <span class="text-red-500">*</span></label>
                    <input name="name" value="{{ old('name', $product->name) }}" required
                           class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                           placeholder="e.g. Monstera Deliciosa">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">Scientific Name</label>
                    <input name="scientific_name" value="{{ old('scientific_name', $product->scientific_name) }}"
                           class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                           placeholder="e.g. Monstera deliciosa">
                </div>
            </div>

            {{-- Category + Type --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">Category</label>
                    <select name="category_id"
                            class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all bg-white">
                        <option value="">— Select category —</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                    @selected((int) old('category_id', $product->category_id) === (int) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">Type <span class="text-red-500">*</span></label>
                    <select name="type" required
                            class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all bg-white">
                        @foreach($types as $type)
                            <option value="{{ $type }}" @selected(old('type', $product->type) === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Price + Compare At + SKU --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">Price ($) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="price"
                           value="{{ old('price', $product->price) }}"
                           class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                           placeholder="0.00">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">Compare At Price ($)</label>
                    <input type="number" step="0.01" min="0" name="compare_at_price"
                           value="{{ old('compare_at_price', $product->compare_at_price) }}"
                           class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                           placeholder="0.00">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">SKU</label>
                    <input name="sku" value="{{ old('sku', $product->sku) }}"
                           class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                           placeholder="e.g. PLT-0042">
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-bold text-[#2a3f32] mb-2">Description</label>
                <textarea name="description" rows="4"
                          class="w-full rounded-xl border border-[#e2e7e0] px-4 py-3 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all resize-none"
                          placeholder="Describe this plant — care level, size, benefits...">{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Active toggle --}}
            <div class="flex items-center gap-3 p-4 bg-[#f7faf6] rounded-2xl border border-[#e8ede6]">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1"
                           @checked((bool) old('is_active', $product->is_active ?? true))
                           class="sr-only peer" id="toggle-active">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-brand/10 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand"></div>
                </label>
                <div>
                    <p class="text-sm font-bold text-gray-700">Product is active</p>
                    <p class="text-xs text-gray-400">Active products appear on the storefront</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.products.index') }}"
                   class="h-11 rounded-full border border-[#dfe4dd] px-6 text-sm font-bold text-gray-500 flex items-center hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="h-11 rounded-full bg-brand px-6 text-sm font-bold text-white hover:bg-[#003a0b] transition-colors shadow-sm">
                    {{ $product->exists ? 'Update Product' : 'Create Product' }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

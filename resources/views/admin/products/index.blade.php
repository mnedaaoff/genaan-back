@extends('admin.layout', [
    'title'             => 'Products & Inventory — Gardentic Admin',
    'searchPlaceholder' => 'Search by name or SKU...',
])

@section('content')

{{-- Page header --}}
<div class="mb-7 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">Products & Inventory</h2>
        <p class="text-sm text-gray-400 mt-1">Manage catalog definitions and track current stock points.</p>
    </div>
    
    <div class="flex items-center gap-3">
        {{-- Search form --}}
        <form method="GET" class="flex items-center gap-3">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" style="font-size:18px">search</span>
                <input type="text" name="q" value="{{ $q ?? '' }}"
                       placeholder="Name or SKU..."
                       class="h-11 rounded-full border border-[#e1e5df] bg-white pl-10 pr-4 text-sm font-medium w-64 focus:outline-none focus:border-brand/40 focus:ring-4 focus:ring-brand/5">
            </div>
            <button type="submit" class="h-11 rounded-full bg-brand px-5 text-sm font-bold text-white hover:bg-[#003a0b] transition-colors">Search</button>
            @if(!empty($q))
                <a href="{{ route('admin.products.index') }}" class="h-11 rounded-full border border-[#e1e5df] px-4 text-sm font-semibold text-gray-500 flex items-center hover:bg-gray-50 transition-colors">Clear</a>
            @endif
        </form>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 h-11 rounded-full bg-[#123f29] px-5 text-sm font-bold text-white hover:bg-black transition-colors shadow-sm ml-2">
            <span class="material-symbols-outlined" style="font-size:18px">add</span> Add Product
        </a>
    </div>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Catalog</span>
            <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-blue-500" style="font-size:16px">category</span>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-[#1a3a2a] font-header">{{ number_format($products->total()) }}</p>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 {{ $lowStockCount > 0 ? 'ring-red-200 bg-red-50/30' : 'ring-[#edf0eb]' }} flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold {{ $lowStockCount > 0 ? 'text-red-500' : 'text-gray-400' }} uppercase tracking-wider">Low Stock</span>
            <div class="w-8 h-8 rounded-xl bg-red-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-red-500" style="font-size:16px">warning</span>
            </div>
        </div>
        <p class="text-3xl font-extrabold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-[#1a3a2a]' }} font-header">{{ number_format($lowStockCount) }}</p>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Value</span>
            <div class="w-8 h-8 rounded-xl bg-brand-light flex items-center justify-center">
                <span class="material-symbols-outlined text-brand" style="font-size:16px">account_balance_wallet</span>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-brand font-header">${{ number_format($inventoryValue, 0) }}</p>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Alert Threshold</span>
            <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center">
                <span class="material-symbols-outlined text-gray-500" style="font-size:16px">tune</span>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-600 font-header">{{ $threshold }} <span class="text-xs font-medium text-gray-400 tracking-normal ml-1">units</span></p>
    </div>
</div>

@php
    $statusClass = fn($active) => $active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500';
@endphp

{{-- Table --}}
<div class="overflow-x-auto rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb]">
    <table class="min-w-full text-left">
        <thead class="text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-[#edf0eb] bg-[#fafcfa]">
            <tr>
                <th class="px-6 py-4">Product</th>
                <th class="px-6 py-4">Category</th>
                <th class="px-6 py-4">Stock Level</th>
                <th class="px-6 py-4">Price</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($products as $product)
            @php $isLow = $product->stock_quantity <= $threshold; @endphp
            <tr class="border-b border-[#f7f9f7] hover:bg-[#fafcfa] transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-brand-light flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-brand" style="font-size:16px">potted_plant</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">{{ $product->name }}</p>
                            <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mt-0.5">{{ $product->sku ?: 'NO SKU' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ $product->category_name ?? '—' }}<br>
                    <span class="text-[10px] text-gray-400 uppercase">{{ $product->type ?? '' }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="text-sm font-bold {{ $isLow ? 'text-red-600' : 'text-gray-700' }}">
                            {{ (int) $product->stock_quantity }}
                        </span>
                        <span class="text-[10px] uppercase font-bold text-gray-400">units</span>
                        @if($isLow)
                            <span class="material-symbols-outlined text-red-500" style="font-size:14px" title="Low stock warning">error</span>
                        @endif
                    </div>
                    <div class="h-1.5 w-24 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $isLow ? 'bg-red-500' : 'bg-[#0f6f34]' }}"
                             style="width: {{ min(100, max(8, ($product->stock_quantity / max(1, $threshold * 2)) * 100)) }}%"></div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm font-bold text-brand">
                    ${{ number_format((float) $product->price, 2) }}
                </td>
                <td class="px-6 py-4">
                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider {{ ($product->is_active ?? true) ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ ($product->is_active ?? true) ? 'Active' : 'Draft' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3 text-xs font-bold">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="text-brand hover:underline inline-flex items-center gap-1">
                            <span class="material-symbols-outlined" style="font-size:14px">edit</span> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" class="inline">
                            @csrf @method('DELETE')
                            <button type="button" onclick="if(confirm('Delete {{ addslashes($product->name) }}? This cannot be undone.')) this.closest('form').submit()" class="text-red-500 hover:underline inline-flex items-center gap-1">
                                <span class="material-symbols-outlined" style="font-size:14px">delete</span> Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center text-sm text-gray-400">
                    No products yet. <a href="{{ route('admin.products.create') }}" class="text-brand font-semibold hover:underline ml-1">Add your first product →</a>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $products->links() }}</div>

@endsection

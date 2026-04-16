@extends('admin.layout', [
    'title'             => 'Procurement — Gardentic Admin',
    'searchPlaceholder' => 'Search suppliers...',
])

@section('content')

{{-- Page header --}}
<div class="mb-7">
    <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">Procurement AI</h2>
    <p class="text-sm text-gray-400 mt-1">Supplier tracking and AI-driven predictive harvest insights.</p>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">

    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
            <span class="material-symbols-outlined text-brand" style="font-size:16px">local_shipping</span>
            Active Suppliers
        </div>
        <p class="text-4xl font-extrabold text-[#1a3a2a] font-header">{{ $suppliers->count() }}</p>
        <p class="text-xs text-brand font-bold mt-2 flex items-center gap-1">
            <span class="material-symbols-outlined" style="font-size:14px">trending_up</span> +2 this month
        </p>
    </div>

    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
            <span class="material-symbols-outlined text-blue-500" style="font-size:16px">monitoring</span>
            Avg. Resell Margin
        </div>
        <p class="text-4xl font-extrabold text-[#1a3a2a] font-header">42.5%</p>
        <p class="text-xs text-gray-400 font-medium mt-2">Target: 45.0%</p>
    </div>

    {{-- Highlight AI Card --}}
    <div class="rounded-3xl bg-brand p-6 shadow-md text-white relative overflow-hidden">
        <div class="absolute right-0 bottom-0 opacity-10">
            <span class="material-symbols-outlined" style="font-size:120px; line-height: 1">psychology</span>
        </div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-green-200 uppercase tracking-wider">Predictive Budget</span>
                <span class="px-2 py-0.5 bg-white/20 rounded-full text-[10px] font-bold">AI Forecast</span>
            </div>
            <p class="text-4xl font-extrabold font-header">$24,850</p>
            <p class="text-xs text-green-100 font-medium mt-2 leading-relaxed">
                Suggested allocation for next quarter to maintain optimal stock levels.
            </p>
        </div>
    </div>

</div>

<div class="grid gap-6 xl:grid-cols-2">

    {{-- Top Categories --}}
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <h3 class="text-lg font-bold text-[#0f4b2f] font-header mb-1">Top Categories To Reorder</h3>
        <p class="text-xs text-gray-400 mb-6">Based on current sales velocity and stock volume</p>
        
        <div class="space-y-5">
            @forelse($topCategories as $category)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm font-semibold text-gray-800">{{ $category->category_name }}</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-sm font-bold text-brand">{{ (int) $category->ordered_qty }}</span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">units</span>
                        </div>
                    </div>
                    <div class="h-2.5 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-[#0f6f34] transition-all"
                             style="width: {{ min(100, max(5, ((int) $category->ordered_qty / 500) * 100)) }}%"></div>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-6 text-gray-400">
                    <span class="material-symbols-outlined mb-2" style="font-size:32px">analytics</span>
                    <p class="text-sm">No procurement triggers active yet.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Supplier Matrix --}}
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <h3 class="text-lg font-bold text-[#0f4b2f] font-header mb-1">Supplier Performance Matrix</h3>
        <p class="text-xs text-gray-400 mb-6">Fulfillment rates and delivery reliability</p>
        
        <div class="space-y-5">
            @forelse($suppliers as $supplier)
                @php $f = $supplier['fulfillment']; @endphp
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                                {{ substr(str_replace('The ', '', $supplier['name']), 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $supplier['name'] }}</p>
                                <p class="text-[11px] text-gray-400 font-medium">{{ $supplier['location'] }}</p>
                            </div>
                        </div>
                        <span class="text-sm font-bold {{ $f < 90 ? 'text-amber-600' : 'text-green-600' }}">
                            {{ $f }}%
                        </span>
                    </div>
                    <div class="h-1.5 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $f < 90 ? 'bg-amber-500' : 'bg-green-500' }} transition-all"
                             style="width: {{ $f }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400 py-4 text-center">No supplier data available.</p>
            @endforelse
        </div>
    </div>

</div>

@endsection

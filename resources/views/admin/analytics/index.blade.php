@extends('admin.layout', [
    'title'             => 'Analytics — Gardentic Admin',
    'searchPlaceholder' => 'Search analytics...',
])

@section('content')

{{-- Page header --}}
<div class="mb-7">
    <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">Analytics</h2>
    <p class="text-sm text-gray-400 mt-1">Revenue intelligence and store performance overview.</p>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-7">

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Revenue</span>
            <div class="w-8 h-8 rounded-xl bg-brand-light flex items-center justify-center">
                <span class="material-symbols-outlined text-brand" style="font-size:16px">payments</span>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-brand font-header">${{ number_format($totalRevenue, 2) }}</p>
        <p class="text-xs text-gray-400 font-medium">From paid orders</p>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Orders</span>
            <div class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-amber-600" style="font-size:16px">shopping_basket</span>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-[#1a3a2a] font-header">{{ number_format($totalOrders) }}</p>
        <p class="text-xs text-gray-400 font-medium">All time</p>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Products</span>
            <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-blue-500" style="font-size:16px">inventory_2</span>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-[#1a3a2a] font-header">{{ number_format($totalProducts) }}</p>
        <p class="text-xs text-gray-400 font-medium">Active SKUs</p>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Customers</span>
            <div class="w-8 h-8 rounded-xl bg-green-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-green-600" style="font-size:16px">group</span>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-[#1a3a2a] font-header">{{ number_format($totalCustomers) }}</p>
        <p class="text-xs text-gray-400 font-medium">Registered</p>
    </div>

</div>

{{-- Main grid --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-7">

    {{-- Sales chart --}}
    <div class="xl:col-span-2 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-lg font-bold text-[#0f4b2f] font-header">Revenue — Last 30 Days</h3>
                <p class="text-xs text-gray-400 mt-0.5">Daily paid order totals</p>
            </div>
        </div>
        <div class="relative h-[260px]">
            <canvas id="analyticsChart"></canvas>
        </div>
    </div>

    {{-- Top products --}}
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <h3 class="text-lg font-bold text-[#0f4b2f] font-header mb-1">Top Products</h3>
        <p class="text-xs text-gray-400 mb-5">By revenue generated</p>
        <div class="space-y-4">
            @php $maxRevenue = $topProducts->max('revenue') ?: 1; @endphp
            @forelse($topProducts as $i => $product)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1.5">
                        <span class="font-semibold text-gray-800 truncate pr-2">{{ $product->name }}</span>
                        <span class="font-bold text-brand shrink-0">${{ number_format($product->revenue) }}</span>
                    </div>
                    <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $i === 0 ? 'bg-brand' : 'bg-brand/50' }} transition-all"
                             style="width: {{ round(($product->revenue / $maxRevenue) * 100) }}%"></div>
                    </div>
                    <div class="text-xs text-gray-400 mt-1">{{ number_format($product->sold_qty) }} units sold</div>
                </div>
            @empty
                <p class="text-sm text-gray-400 py-4 text-center">No product sales data yet.</p>
            @endforelse
        </div>
    </div>

</div>

{{-- Bottom row --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

    {{-- Recent Activity --}}
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <h3 class="text-lg font-bold text-[#0f4b2f] font-header mb-5">Recent Activity</h3>
        <div class="space-y-4">
            @forelse($activityLogs as $log)
                <div class="flex items-start gap-4">
                    <div class="w-9 h-9 rounded-full bg-brand-light text-brand flex items-center justify-center shrink-0 mt-0.5">
                        <span class="material-symbols-outlined" style="font-size:16px">bolt</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800">{{ $log->action ?? 'System Event' }}</p>
                        @if(!empty($log->description))
                            <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $log->description }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-0.5">{{ \Carbon\Carbon::parse($log->created_at ?? now())->diffForHumans() }}</p>
                    </div>
                </div>
                @if(!$loop->last)
                    <hr class="border-gray-100">
                @endif
            @empty
                <p class="text-sm text-gray-400 py-6 text-center">No recent activity recorded.</p>
            @endforelse
        </div>
    </div>

    {{-- Sales by product type (from salesByType) --}}
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <h3 class="text-lg font-bold text-[#0f4b2f] font-header mb-1">Product Type Breakdown</h3>
        <p class="text-xs text-gray-400 mb-5">Count by type in current catalog</p>
        <div class="space-y-4">
            @php $maxTypeCount = max(array_values($salesByType) ?: [1]); @endphp
            @forelse($salesByType as $type => $count)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1.5">
                        <span class="font-semibold text-gray-800 capitalize">{{ str_replace('_', ' ', $type) }}</span>
                        <span class="font-bold text-gray-600">{{ number_format($count) }}</span>
                    </div>
                    <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-[#0f6f34]"
                             style="width: {{ round(($count / $maxTypeCount) * 100) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400 py-4 text-center">No product type data yet.</p>
            @endforelse
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function() {
    const raw = @json($salesChart);
    const labels = raw.map(r => {
        const d = new Date(r.day);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    });
    const data = raw.map(r => parseFloat(r.amount) || 0);

    const ctx = document.getElementById('analyticsChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(15, 122, 52, 0.18)');
    gradient.addColorStop(1, 'rgba(15, 122, 52, 0.01)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels.length ? labels : ['No data'],
            datasets: [{
                label: 'Revenue',
                data: data.length ? data : [0],
                borderColor: '#0f7a34',
                backgroundColor: gradient,
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointRadius: 3,
                pointBackgroundColor: '#0f7a34',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f4b2f',
                    titleColor: '#d1ead8',
                    bodyColor: '#fff',
                    bodyFont: { weight: 'bold', size: 13 },
                    padding: 12,
                    cornerRadius: 12,
                    callbacks: {
                        label: ctx => ' $' + ctx.parsed.y.toLocaleString('en-US', { minimumFractionDigits: 2 })
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 11, weight: '600' } },
                    border: { display: false }
                },
                y: {
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: {
                        color: '#94a3b8',
                        font: { size: 11, weight: '600' },
                        callback: v => '$' + v.toLocaleString()
                    },
                    border: { display: false }
                }
            }
        }
    });
})();
</script>
@endsection
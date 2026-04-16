@extends('admin.layout', [
    'title' => 'Dashboard Overview — Gardentic Admin',
    'searchPlaceholder' => 'Search globally...',
])

@section('content')

{{-- Welcome header --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-7">
    <div>
        <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">Overview</h2>
        <p class="text-sm text-gray-400 mt-1">Here's what's happening today.</p>
    </div>
    <div class="flex items-center gap-3">
        <button class="flex items-center gap-2 h-11 px-5 rounded-full border border-[#dfe4dd] bg-white text-sm font-bold text-gray-600 hover:bg-gray-50 transition-colors shadow-sm">
            <span class="material-symbols-outlined" style="font-size:18px">download</span>
            Export Report
        </button>
    </div>
</div>

{{-- Top tier cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
    
    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col justify-between hover:shadow-md transition-shadow relative overflow-hidden group">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider relative z-10">Total Revenue</span>
            <div class="w-8 h-8 rounded-xl bg-green-50 flex items-center justify-center relative z-10 group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined text-green-600" style="font-size:16px">payments</span>
            </div>
        </div>
        <div class="relative z-10">
            <p class="text-3xl font-extrabold text-brand font-header">${{ number_format($cards['total_revenue']) }}</p>
            <p class="text-[11px] font-bold text-green-600 mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:14px">trending_up</span> Paid only
            </p>
        </div>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col justify-between hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Orders</span>
            <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-blue-500" style="font-size:16px">local_mall</span>
            </div>
        </div>
        <div>
            <p class="text-3xl font-extrabold text-[#1a3a2a] font-header">{{ number_format($cards['total_orders']) }}</p>
            <p class="text-[11px] font-medium text-gray-400 mt-1 flex items-center gap-1">
                Pending: {{ $ordersByStatus['pending'] ?? 0 }}
            </p>
        </div>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col justify-between hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Unread Chats</span>
            <div class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-amber-500" style="font-size:16px">support_agent</span>
            </div>
        </div>
        <div>
            <p class="text-3xl font-extrabold text-[#1a3a2a] font-header">{{ number_format($cards['unread_support_messages']) }}</p>
            <p class="text-[11px] font-medium {{ $cards['unread_support_messages'] > 0 ? 'text-amber-500 font-bold' : 'text-gray-400' }} mt-1 flex items-center gap-1">
                Requires response
            </p>
        </div>
    </div>

    <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#edf0eb] flex flex-col justify-between hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Customers</span>
            <div class="w-8 h-8 rounded-xl bg-purple-50 flex items-center justify-center">
                <span class="material-symbols-outlined text-purple-500" style="font-size:16px">group</span>
            </div>
        </div>
        <div>
            <p class="text-3xl font-extrabold text-[#1a3a2a] font-header">{{ number_format($cards['total_customers']) }}</p>
            <p class="text-[11px] font-medium mt-1 flex items-center gap-1 text-gray-400">
                Registered
            </p>
        </div>
    </div>
</div>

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

<div class="grid xl:grid-cols-3 gap-6">

    {{-- Recent Orders --}}
    <div class="xl:col-span-2 rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb] overflow-hidden">
        <div class="flex items-center justify-between px-6 py-5 border-b border-[#f0f2ee]">
            <h3 class="text-lg font-bold text-[#0f4b2f] font-header">Recent Orders</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-brand hover:underline">View All</a>
        </div>
        <table class="min-w-full text-left">
            <thead class="text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-[#edf0eb] bg-[#fafcfa]">
                <tr>
                    <th class="px-6 py-3">Order</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
            @php
                $badges = [
                    'pending' => 'bg-amber-50 text-amber-600',
                    'confirmed' => 'bg-blue-50 text-blue-600',
                    'processing' => 'bg-purple-50 text-purple-600',
                    'shipped' => 'bg-indigo-50 text-indigo-600',
                    'delivered' => 'bg-green-50 text-green-700',
                    'cancelled' => 'bg-red-50 text-red-600',
                ];
            @endphp
            @forelse($recentOrders as $order)
                <tr class="border-b border-[#f7f9f7] hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-3.5"><span class="font-bold text-gray-800 text-sm">{{ $order->order_number ?? '#GDT-'.$order->id }}</span></td>
                    <td class="px-6 py-3.5 text-sm font-bold text-brand">${{ number_format((float)$order->total, 2) }}</td>
                    <td class="px-6 py-3.5">
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase {{ $badges[$order->status] ?? 'bg-gray-100 text-gray-500' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5 text-right">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-bold text-brand hover:underline">Manage</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-sm text-gray-400">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Recent Activity --}}
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
        <h3 class="text-lg font-bold text-[#0f4b2f] font-header mb-5">Recent Activity Logs</h3>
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

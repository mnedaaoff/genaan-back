@extends('admin.layout', [
    'title'             => 'Orders — Gardentic Admin',
    'searchPlaceholder' => 'Search orders...',
])

@section('content')

{{-- Page header --}}
<div class="mb-7 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">Orders</h2>
        <p class="text-sm text-gray-400 mt-1">Manage and track all customer transactions.</p>
    </div>

    {{-- Filter form --}}
    <form method="GET" class="flex items-center gap-3 flex-wrap">
        <select name="status"
                class="h-11 rounded-full border border-[#e1e5df] bg-white px-4 text-sm font-medium focus:outline-none focus:border-brand/40 focus:ring-4 focus:ring-brand/5">
            <option value="">All Statuses</option>
            @foreach($statuses as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit"
                class="h-11 rounded-full bg-brand px-5 text-sm font-bold text-white hover:bg-[#003a0b] transition-colors">
            Filter
        </button>
        @if(!empty($status))
            <a href="{{ route('admin.orders.index') }}"
               class="h-11 rounded-full border border-[#e1e5df] px-4 text-sm font-semibold text-gray-500 flex items-center hover:bg-gray-50 transition-colors">
                Clear
            </a>
        @endif
    </form>
</div>

@php
    $statusBadge = [
        'pending'    => 'bg-amber-50 text-amber-700',
        'confirmed'  => 'bg-blue-50 text-blue-700',
        'processing' => 'bg-purple-50 text-purple-700',
        'shipped'    => 'bg-indigo-50 text-indigo-700',
        'delivered'  => 'bg-green-50 text-green-700',
        'cancelled'  => 'bg-red-50 text-red-700',
    ];
    $paymentBadge = [
        'paid'     => 'bg-green-50 text-green-700',
        'pending'  => 'bg-amber-50 text-amber-700',
        'failed'   => 'bg-red-50 text-red-700',
        'refunded' => 'bg-gray-100 text-gray-600',
    ];
@endphp

{{-- Table --}}
<div class="overflow-x-auto rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb]">
    <table class="min-w-full text-left">
        <thead class="text-xs font-bold text-gray-400 uppercase tracking-wider border-b border-[#edf0eb]">
            <tr>
                <th class="px-6 py-4">Order</th>
                <th class="px-6 py-4">Date</th>
                <th class="px-6 py-4">Customer</th>
                <th class="px-6 py-4">Total</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Payment</th>
                <th class="px-6 py-4 text-right">Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr class="border-b border-[#f7f9f7] hover:bg-[#fafcfa] transition-colors">
                <td class="px-6 py-4">
                    <span class="font-bold text-brand text-sm">{{ $order->order_number ?? '#GDT-'.$order->id }}</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ optional($order->created_at)->format('M d, Y') }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-700 font-medium">
                    {{ trim(($order->user->first_name ?? '').' '.($order->user->last_name ?? '')) ?: ($order->user->email ?? 'Guest') }}
                </td>
                <td class="px-6 py-4 text-sm font-bold text-brand">
                    ${{ number_format((float) $order->total, 2) }}
                </td>
                <td class="px-6 py-4">
                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $statusBadge[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $paymentBadge[$order->payment_status] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:underline">
                        <span class="material-symbols-outlined" style="font-size:14px">visibility</span>
                        View
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="px-6 py-16 text-center text-sm text-gray-400">
                    @if(!empty($status))
                        No orders with status "<span class="font-semibold text-gray-600">{{ $status }}</span>".
                    @else
                        No orders found.
                    @endif
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $orders->links() }}</div>

@endsection

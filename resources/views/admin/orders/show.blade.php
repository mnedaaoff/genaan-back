@extends('admin.layout', [
    'title'       => 'Order ' . ($order->order_number ?? '#GDT-' . $order->id) . ' — Gardentic Admin',
    'searchPlaceholder' => 'Search orders...',
])

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
    <a href="{{ route('admin.orders.index') }}" class="hover:text-brand font-medium transition-colors">Orders</a>
    <span class="material-symbols-outlined" style="font-size:16px">chevron_right</span>
    <span class="font-semibold text-gray-700">{{ $order->order_number ?? '#GDT-'.$order->id }}</span>
</div>

@php
    $statusBadge = [
        'pending'    => 'bg-amber-50 text-amber-700 border-amber-200',
        'confirmed'  => 'bg-blue-50 text-blue-700 border-blue-200',
        'processing' => 'bg-purple-50 text-purple-700 border-purple-200',
        'shipped'    => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'delivered'  => 'bg-green-50 text-green-700 border-green-200',
        'cancelled'  => 'bg-red-50 text-red-700 border-red-200',
    ];
    $paymentBadge = [
        'paid'    => 'bg-green-50 text-green-700 border-green-200',
        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
        'failed'  => 'bg-red-50 text-red-700 border-red-200',
        'refunded'=> 'bg-gray-100 text-gray-600 border-gray-200',
    ];
    $sc = $statusBadge[$order->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
    $pc = $paymentBadge[$order->payment_status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
@endphp

<div class="grid gap-6 xl:grid-cols-3">

    {{-- Main order card --}}
    <div class="xl:col-span-2 space-y-5">

        {{-- Header card --}}
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-extrabold text-[#0f4b2f] font-header">
                        {{ $order->order_number ?? '#GDT-'.$order->id }}
                    </h3>
                    <p class="text-sm text-gray-400 mt-1">
                        Placed {{ optional($order->created_at)->format('M d, Y · h:i A') }}
                    </p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-xs font-bold uppercase tracking-wider border rounded-full px-3 py-1 {{ $sc }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-wider border rounded-full px-3 py-1 {{ $pc }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>

            {{-- Totals --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
                <div class="rounded-2xl bg-[#f7faf6] p-4">
                    <p class="text-xs font-semibold text-gray-400 mb-1">Subtotal</p>
                    <p class="text-xl font-extrabold text-[#1b3f2e]">${{ number_format((float) $order->subtotal, 2) }}</p>
                </div>
                @if(!empty($order->discount))
                    <div class="rounded-2xl bg-red-50 p-4">
                        <p class="text-xs font-semibold text-gray-400 mb-1">Discount</p>
                        <p class="text-xl font-extrabold text-red-600">-${{ number_format((float) $order->discount, 2) }}</p>
                    </div>
                @endif
                <div class="rounded-2xl bg-brand-light p-4">
                    <p class="text-xs font-semibold text-gray-400 mb-1">Total</p>
                    <p class="text-xl font-extrabold text-brand">${{ number_format((float) $order->total, 2) }}</p>
                </div>
            </div>

            {{-- Update status form --}}
            <div class="border-t border-[#f0f2ee] pt-5">
                <p class="text-sm font-bold text-gray-500 mb-3">Update Status</p>
                <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}"
                      class="flex flex-wrap items-center gap-3">
                    @csrf @method('PUT')
                    <select name="status"
                            class="h-11 rounded-xl border border-[#e1e5df] bg-white px-3 text-sm font-medium focus:outline-none focus:border-brand/40 focus:ring-4 focus:ring-brand/5">
                        @foreach($statuses as $s)
                            <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <select name="payment_status"
                            class="h-11 rounded-xl border border-[#e1e5df] bg-white px-3 text-sm font-medium focus:outline-none focus:border-brand/40 focus:ring-4 focus:ring-brand/5">
                        @foreach($paymentStatuses as $s)
                            <option value="{{ $s }}" @selected($order->payment_status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="h-11 rounded-xl bg-brand px-5 text-sm font-bold text-white hover:bg-[#003a0b] transition-colors">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>

        {{-- Order items (if relationship exists) --}}
        @if($order->relationLoaded('items') && $order->items->count())
            <div class="rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#f0f2ee]">
                    <h4 class="font-bold text-[#0f4b2f]">Order Items</h4>
                </div>
                <table class="min-w-full text-left">
                    <thead class="text-xs font-bold text-gray-400 uppercase tracking-wider border-b border-[#f0f2ee]">
                        <tr>
                            <th class="px-6 py-3">Product</th>
                            <th class="px-6 py-3">Qty</th>
                            <th class="px-6 py-3">Unit Price</th>
                            <th class="px-6 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr class="border-b border-[#f7f9f7] text-sm">
                                <td class="px-6 py-3.5 font-semibold text-gray-800">{{ $item->product->name ?? 'Deleted Product' }}</td>
                                <td class="px-6 py-3.5 text-gray-500">{{ $item->quantity }}</td>
                                <td class="px-6 py-3.5 text-gray-600">${{ number_format((float)$item->unit_price, 2) }}</td>
                                <td class="px-6 py-3.5 text-right font-bold text-brand">${{ number_format((float)($item->quantity * $item->unit_price), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

    {{-- Sidebar: Customer + Shipping --}}
    <div class="space-y-5">

        {{-- Customer details --}}
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb]">
            <h4 class="text-base font-bold text-[#0f4b2f] font-header mb-4">Customer</h4>

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-brand-light flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-brand" style="font-size:18px">person</span>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800">
                        {{ trim(($order->user->first_name ?? '').' '.($order->user->last_name ?? '')) ?: 'Guest Customer' }}
                    </p>
                    <p class="text-xs text-gray-400">{{ $order->user->email ?? 'No email on file' }}</p>
                </div>
            </div>

            @if($order->user)
                <div class="border-t border-[#f0f2ee] pt-4">
                    <a href="{{ route('admin.customers.index') }}?q={{ urlencode($order->user->email ?? '') }}"
                       class="flex items-center gap-2 text-xs font-bold text-brand hover:underline">
                        <span class="material-symbols-outlined" style="font-size:14px">open_in_new</span>
                        View customer profile
                    </a>
                </div>
            @endif
        </div>

        {{-- Notes / if any --}}
        @if(!empty($order->notes))
            <div class="rounded-3xl bg-[#fffbea] border border-amber-100 p-5">
                <div class="flex items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-amber-500" style="font-size:16px">sticky_note_2</span>
                    <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">Order Note</p>
                </div>
                <p class="text-sm text-amber-800">{{ $order->notes }}</p>
            </div>
        @endif

        {{-- Back link --}}
        <a href="{{ route('admin.orders.index') }}"
           class="flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-brand transition-colors">
            <span class="material-symbols-outlined" style="font-size:18px">arrow_back</span>
            Back to orders
        </a>

    </div>

</div>

@endsection

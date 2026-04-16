@extends('admin.layout', [
    'title'             => 'Customers — Gardentic Admin',
    'searchPlaceholder' => 'Search customers...',
])

@section('content')

{{-- Page header --}}
<div class="mb-7 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">Customers</h2>
        <p class="text-sm text-gray-400 mt-1">Track purchase history and spend per customer.</p>
    </div>
    {{-- Search form --}}
    <form method="GET" class="flex items-center gap-3">
        <div class="relative">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" style="font-size:18px">search</span>
            <input type="text" name="q" value="{{ $q ?? '' }}"
                   placeholder="Name, email, phone..."
                   class="h-11 rounded-full border border-[#e1e5df] bg-white pl-10 pr-4 text-sm font-medium w-64 focus:outline-none focus:border-brand/40 focus:ring-4 focus:ring-brand/5">
        </div>
        <button type="submit"
                class="h-11 rounded-full bg-brand px-5 text-sm font-bold text-white hover:bg-[#003a0b] transition-colors">
            Search
        </button>
        @if(!empty($q))
            <a href="{{ route('admin.customers.index') }}"
               class="h-11 rounded-full border border-[#e1e5df] px-4 text-sm font-semibold text-gray-500 flex items-center hover:bg-gray-50 transition-colors">
                Clear
            </a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="overflow-x-auto rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb]">
    <table class="min-w-full text-left">
        <thead class="text-xs font-bold text-gray-400 uppercase tracking-wider border-b border-[#edf0eb]">
            <tr>
                <th class="px-6 py-4">Customer</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4">Phone</th>
                <th class="px-6 py-4">Orders</th>
                <th class="px-6 py-4">Total Spent</th>
                <th class="px-6 py-4">Member Since</th>
            </tr>
        </thead>
        <tbody>
        @forelse($customers as $customer)
            @php $row = $spend[$customer->id] ?? null; @endphp
            <tr class="border-b border-[#f7f9f7] hover:bg-[#fafcfa] transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-brand-light text-brand flex items-center justify-center text-sm font-bold shrink-0">
                            {{ strtoupper(substr($customer->first_name ?: ($customer->email ?: 'G'), 0, 1)) }}
                        </div>
                        <span class="text-sm font-semibold text-gray-800">{{ trim(($customer->first_name ?? '').' '.($customer->last_name ?? '')) ?: 'Unnamed Customer' }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->email ?: '—' }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">—</td>
                <td class="px-6 py-4 text-sm font-semibold text-gray-700">
                    {{ (int)($row->total_orders ?? 0) }}
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm font-bold text-brand">
                        ${{ number_format((float)($row->total_spent ?? 0), 2) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-400">
                    {{ optional($customer->created_at)->format('M d, Y') ?? '—' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center text-sm text-gray-400">
                    @if(!empty($q))
                        No customers found matching "<span class="font-semibold text-gray-600">{{ $q }}</span>".
                    @else
                        No customers yet.
                    @endif
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $customers->links() }}</div>

@endsection

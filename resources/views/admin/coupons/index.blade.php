@extends('admin.layout', [
    'title'             => 'Coupons — Gardentic Admin',
    'searchPlaceholder' => 'Search coupons...',
])

@section('content')

{{-- Page header --}}
<div class="mb-7 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">Coupons</h2>
        <p class="text-sm text-gray-400 mt-1">Manage promotional codes and discount campaigns.</p>
    </div>
</div>

<div class="grid xl:grid-cols-3 gap-6">

    {{-- Create Coupon Form (Sidebar) --}}
    <div class="xl:col-span-1">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-[#edf0eb] sticky top-24">
            <h3 class="text-lg font-bold text-[#0f4b2f] font-header mb-5">Create Coupon</h3>
            <form method="POST" action="{{ route('admin.coupons.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Coupon Code <span class="text-red-500">*</span></label>
                    <input name="code" required
                           class="h-11 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                           placeholder="e.g. SPRING2026">
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Type</label>
                        <select name="type"
                                class="h-11 w-full rounded-xl border border-[#e2e7e0] px-3 text-sm font-medium bg-white focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all">
                            <option value="percent">Percentage</option>
                            <option value="fixed">Fixed Amount</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Value <span class="text-red-500">*</span></label>
                        <input name="value" type="number" step="0.01" required
                               class="h-11 w-full rounded-xl border border-[#e2e7e0] px-3 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                               placeholder="10 / 15.00">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Min Order</label>
                        <input name="min_order" type="number" step="0.01"
                               class="h-11 w-full rounded-xl border border-[#e2e7e0] px-3 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                               placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Usage Limit</label>
                        <input name="usage_limit" type="number"
                               class="h-11 w-full rounded-xl border border-[#e2e7e0] px-3 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                               placeholder="unlimited">
                    </div>
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wider">Expiry Date</label>
                    <input name="expires_at" type="date"
                           class="h-11 w-full rounded-xl border border-[#e2e7e0] px-3 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all">
                </div>

                <button type="submit"
                        class="w-full h-11 mt-2 rounded-xl bg-brand font-bold text-white hover:bg-[#003a0b] transition-colors shadow-sm">
                    Create Coupon
                </button>
            </form>
        </div>
    </div>

    {{-- Coupons List --}}
    <div class="xl:col-span-2">
        <div class="overflow-x-auto rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb]">
            <table class="min-w-full text-left">
                <thead class="text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-[#edf0eb]">
                    <tr>
                        <th class="px-5 py-4">Code</th>
                        <th class="px-5 py-4">Discount</th>
                        <th class="px-5 py-4">Usage</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($coupons as $coupon)
                    <tr class="border-b border-[#f7f9f7] hover:bg-[#fafcfa] transition-colors">
                        <td class="px-5 py-4">
                            <span class="font-bold text-brand uppercase tracking-wider bg-brand-light px-2 py-1 rounded-md text-xs border border-brand/10">
                                {{ $coupon->code }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-sm font-bold text-gray-700">
                            {{ $coupon->type === 'percent' ? $coupon->value.'%' : '$'.number_format((float) $coupon->value, 2) }}
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-500">
                            {{ (int) $coupon->used_count }} <span class="text-gray-300 mx-1">/</span> {{ $coupon->usage_limit ?? '∞' }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider {{ $coupon->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $coupon->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right space-x-2">
                            <form method="POST" action="{{ route('admin.coupons.toggle', $coupon->id) }}" class="inline-block">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-xs font-bold {{ $coupon->is_active ? 'text-amber-500 hover:text-amber-600' : 'text-green-500 hover:text-green-600' }} hover:underline">
                                    {{ $coupon->is_active ? 'Disable' : 'Enable' }}
                                </button>
                            </form>
                            <span class="text-gray-300">|</span>
                            <form method="POST" action="{{ route('admin.coupons.destroy', $coupon->id) }}" class="inline-block">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete coupon?')" class="text-xs font-bold text-red-500 hover:text-red-700 hover:underline">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center text-sm text-gray-400">
                            No coupons created yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $coupons->links() }}</div>
    </div>
</div>
@endsection

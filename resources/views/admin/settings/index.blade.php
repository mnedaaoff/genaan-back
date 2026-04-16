@extends('admin.layout', [
    'title'             => 'Settings — Gardentic Admin',
    'searchPlaceholder' => 'Search settings...',
])

@section('content')

{{-- Page header --}}
<div class="mb-7">
    <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">System Settings</h2>
    <p class="text-sm text-gray-400 mt-1">Configure global platform preferences and security.</p>
</div>

<div class="grid gap-6 xl:grid-cols-2">

    {{-- System Preferences --}}
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb] overflow-hidden">
        <div class="px-6 py-5 border-b border-[#f0f2ee] bg-[#fafcfa]">
            <h3 class="text-lg font-bold text-[#0f4b2f] font-header flex items-center gap-2">
                <span class="material-symbols-outlined" style="font-size:20px">tune</span>
                Operational Preferences
            </h3>
        </div>
        
        <form method="POST" action="{{ route('admin.settings.update') }}" class="p-6 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-bold text-[#2a3f32] mb-2">Stock Alert Threshold</label>
                <input type="number" name="stock_alert_threshold" 
                       value="{{ old('stock_alert_threshold', $settings['stock_alert_threshold'] ?? 20) }}" 
                       class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all">
                <p class="text-xs text-gray-400 mt-1.5">Products falling below this quantity will trigger a low-stock alert in inventory.</p>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">Base Currency</label>
                    <input name="currency" value="{{ old('currency', $settings['currency'] ?? 'USD') }}" 
                           class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                           placeholder="USD">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#2a3f32] mb-2">Timezone</label>
                    <input name="timezone" value="{{ old('timezone', $settings['timezone'] ?? config('app.timezone')) }}" 
                           class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"
                           placeholder="UTC">
                </div>
            </div>
            
            <div class="pt-2">
                <button type="submit" class="h-11 rounded-xl bg-brand px-6 text-sm font-bold text-white hover:bg-[#003a0b] transition-colors shadow-sm inline-flex items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size:18px">save</span>
                    Save Preferences
                </button>
            </div>
        </form>
    </div>

    {{-- Security / Password --}}
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb] overflow-hidden">
        <div class="px-6 py-5 border-b border-[#f0f2ee] bg-[#fafcfa]">
            <h3 class="text-lg font-bold text-[#0f4b2f] font-header flex items-center gap-2">
                <span class="material-symbols-outlined" style="font-size:20px">lock</span>
                Security Details
            </h3>
        </div>
        
        <form method="POST" action="{{ route('admin.settings.password') }}" class="p-6 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-bold text-[#2a3f32] mb-2">Current Password</label>
                <input type="password" name="current_password" required
                       class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all">
            </div>
            
            <div>
                <label class="block text-sm font-bold text-[#2a3f32] mb-2">New Password</label>
                <input type="password" name="new_password" required minlength="8"
                       class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all">
            </div>
            
            <div>
                <label class="block text-sm font-bold text-[#2a3f32] mb-2">Confirm New Password</label>
                <input type="password" name="new_password_confirmation" required minlength="8"
                       class="h-12 w-full rounded-xl border border-[#e2e7e0] px-4 text-sm font-medium focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all">
            </div>
            
            <div class="pt-2">
                <button type="submit" class="h-11 rounded-xl bg-[#123f29] px-6 text-sm font-bold text-white hover:bg-black transition-colors shadow-sm inline-flex items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size:18px">key</span>
                    Update Password
                </button>
            </div>
        </form>
    </div>

</div>

@endsection

@props(['route', 'icon', 'active' => false])

@php
    // Check if the current route matches the link route dynamically
    $isActive = $active || request()->routeIs($route . '*');
    $activeClasses = $isActive 
        ? 'bg-white text-brand shadow-sm font-semibold' 
        : 'text-slate-600 hover:bg-slate-200/50 font-medium';
@endphp

<a href="{{ route($route) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all duration-200 {{ $activeClasses }}">
    
    <!-- Render specific icons based on the passed 'icon' prop using inline SVGs to avoid extra http requests -->
    @if($icon == 'layout-dashboard')
        <svg class="w-[18px] h-[18px] opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
    @elseif($icon == 'package')
        <svg class="w-[18px] h-[18px] opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
    @elseif($icon == 'shopping-cart')
        <svg class="w-[18px] h-[18px] opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
    @elseif($icon == 'users')
        <svg class="w-[18px] h-[18px] opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
    @elseif($icon == 'bar-chart-3')
        <svg class="w-[18px] h-[18px] opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
    @endif

    {{ $slot }}
</a>
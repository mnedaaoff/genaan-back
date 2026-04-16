<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Gardentic Admin' }}</title>

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    {{-- Tailwind via CDN for Admin --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#00450d',
                            light: '#e6ede8',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        header: ['Manrope', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Minimal elegant scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
    </style>
</head>
<body class="bg-[#f0f4f0] text-[#1a3a2a] min-h-screen flex selection:bg-brand selection:text-white antialiased">

    {{-- Sidebar --}}
    <aside class="w-[260px] bg-[#f8faf7] text-gray-800 flex flex-col border-r border-[#e1e5df] fixed inset-y-0 left-0 z-50">
        {{-- Logo --}}
        <div class="h-[75px] flex items-center px-6 border-b border-[#e1e5df] shrink-0">
            <img src="{{ asset('assets/icons/name-logo.svg') }}" alt="Genaan" class="h-9 w-auto">
        </div>

        {{-- Navigation Menu --}}
        <div class="flex-1 overflow-y-auto px-4 py-6 space-y-8 scrollbar-hide">

            {{-- Overview Group --}}
            <div>
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-3 text-left">Overview</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard', 'admin.analytics.*') ? 'bg-[#e6ede8] text-brand font-bold' : 'text-gray-500 hover:text-brand hover:bg-[#e6ede8] font-semibold' }}">
                        <span class="material-symbols-outlined" style="font-size:20px; font-variation-settings:'FILL' {{ request()->routeIs('admin.dashboard') ? '1' : '0' }}">dashboard</span>
                        <span class="text-sm">Dashboard</span>
                    </a>
                </div>
            </div>

            {{-- Commerce Group --}}
            <div>
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-3 text-left">Commerce</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.orders.index') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-[#e6ede8] text-brand font-bold' : 'text-gray-500 hover:text-brand hover:bg-[#e6ede8] font-semibold' }}">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined" style="font-size:20px; font-variation-settings:'FILL' {{ request()->routeIs('admin.orders.*') ? '1' : '0' }}">inventory_2</span>
                            <span class="text-sm">Orders</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.products.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.inventory.*') ? 'bg-[#e6ede8] text-brand font-bold' : 'text-gray-500 hover:text-brand hover:bg-[#e6ede8] font-semibold' }}">
                        <span class="material-symbols-outlined" style="font-size:20px; font-variation-settings:'FILL' {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.inventory.*') ? '1' : '0' }}">potted_plant</span>
                        <span class="text-sm">Catalog & Stock</span>
                    </a>

                    <a href="{{ route('admin.customers.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.customers.*') ? 'bg-[#e6ede8] text-brand font-bold' : 'text-gray-500 hover:text-brand hover:bg-[#e6ede8] font-semibold' }}">
                        <span class="material-symbols-outlined" style="font-size:20px; font-variation-settings:'FILL' {{ request()->routeIs('admin.customers.*') ? '1' : '0' }}">group</span>
                        <span class="text-sm">Customers</span>
                    </a>

                    <a href="{{ route('admin.coupons.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.coupons.*') ? 'bg-[#e6ede8] text-brand font-bold' : 'text-gray-500 hover:text-brand hover:bg-[#e6ede8] font-semibold' }}">
                        <span class="material-symbols-outlined" style="font-size:20px; font-variation-settings:'FILL' {{ request()->routeIs('admin.coupons.*') ? '1' : '0' }}">local_offer</span>
                        <span class="text-sm">Coupons</span>
                    </a>

                    <a href="{{ route('admin.procurement.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.procurement.*') ? 'bg-[#e6ede8] text-brand font-bold' : 'text-gray-500 hover:text-brand hover:bg-[#e6ede8] font-semibold' }}">
                        <span class="material-symbols-outlined" style="font-size:20px; font-variation-settings:'FILL' {{ request()->routeIs('admin.procurement.*') ? '1' : '0' }}">local_shipping</span>
                        <span class="text-sm">Procurement AI</span>
                    </a>
                </div>
            </div>

            {{-- Support & App Group --}}
            <div>
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-3 text-left">System</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.chats.index') }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.chats.*') ? 'bg-[#e6ede8] text-brand font-bold' : 'text-gray-500 hover:text-brand hover:bg-[#e6ede8] font-semibold' }}">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined" style="font-size:20px; font-variation-settings:'FILL' {{ request()->routeIs('admin.chats.*') ? '1' : '0' }}">forum</span>
                            <span class="text-sm">Support Chats</span>
                        </div>
                    </a>

                    <a href="{{ route('admin.settings.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-[#e6ede8] text-brand font-bold' : 'text-gray-500 hover:text-brand hover:bg-[#e6ede8] font-semibold' }}">
                        <span class="material-symbols-outlined" style="font-size:20px; font-variation-settings:'FILL' {{ request()->routeIs('admin.settings.*') ? '1' : '0' }}">settings</span>
                        <span class="text-sm">Settings</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Admin User Profile (Bottom) --}}
        <div class="p-4 border-t border-[#e1e5df] shrink-0">
            <div class="flex items-center gap-3 bg-white p-2.5 rounded-2xl border border-[#e1e5df] shadow-sm">
                <div class="w-9 h-9 rounded-full bg-brand-light text-brand flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr(auth()->user()->first_name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800 truncate text-left">{{ auth()->user()->first_name ?? 'Admin User' }}</p>
                    <p class="text-[10px] text-gray-500 truncate text-left">{{ auth()->user()->email ?? 'admin@genaan.com' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                        <span class="material-symbols-outlined" style="font-size:18px">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main wrapper --}}
    <div class="flex-1 ml-[260px] flex flex-col min-h-screen relative">
        
        {{-- Top Header --}}
        <header class="h-[75px] bg-[#f0f4f0]/80 backdrop-blur-md border-b border-[#e1e5df] flex items-center justify-between px-8 sticky top-0 z-40">
            
            {{-- Global Search --}}
            <div class="w-96 relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" style="font-size:18px">search</span>
                <input type="text" 
                       placeholder="{{ $searchPlaceholder ?? 'Search globally...' }}"
                       class="w-full h-11 bg-white border border-[#e1e5df] rounded-full pl-11 pr-4 text-sm font-medium focus:outline-none focus:border-brand/40 focus:ring-4 focus:ring-brand/5 shadow-sm transition-all text-gray-800 placeholder-gray-400">
            </div>

            {{-- Action Icons --}}
            <div class="flex items-center gap-4">
                <button class="w-10 h-10 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-200/50 hover:text-brand transition-colors relative">
                    <span class="material-symbols-outlined" style="font-size:22px">notifications</span>
                </button>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="p-8 flex-1">
            @if(session('status'))
                <div class="mb-6 rounded-2xl bg-green-50 border border-green-200 p-4 flex items-center gap-3">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                    <p class="text-sm font-bold text-green-800">{{ session('status') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 flex flex-col gap-2">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-red-600">error</span>
                        <p class="text-sm font-bold text-red-800">Please correct the errors below:</p>
                    </div>
                    <ul class="list-disc list-inside text-sm font-medium text-red-700 ml-9">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
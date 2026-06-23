@php
    $isAdmin = auth()->user()->role === 'admin';
    $isPenjaga = auth()->user()->role === 'penjaga';
@endphp

{{-- Logo --}}
<div class="flex items-center gap-3 px-5 py-5 border-b border-gray-200 dark:border-gray-800/50 transition-colors duration-300">
    @if(!empty($settings['app_logo']) && Storage::disk('public')->exists($settings['app_logo']))
        <img src="{{ Storage::disk('public')->url($settings['app_logo']) }}" alt="Logo" class="w-9 h-9 object-contain rounded-xl flex-shrink-0">
    @else
        <div class="w-9 h-9 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/20 flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21L9 9l4 6 4-8 4 14H3z"/>
            </svg>
        </div>
    @endif
    <div class="min-w-0">
        <h1 class="text-sm font-bold text-gray-900 dark:text-white truncate transition-colors">{{ $settings['app_name'] ?? 'Basecamp' }}</h1>
        <p class="text-[10px] text-emerald-600 dark:text-emerald-400 font-medium uppercase tracking-wider transition-colors">Pendakian</p>
    </div>
    {{-- Close button (mobile) --}}
    <button @click="sidebarMobile = false" class="lg:hidden ml-auto p-1.5 text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>

{{-- Navigation --}}
<nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
    {{-- Role badge --}}
    <div class="px-3 mb-4">
        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-semibold uppercase tracking-wider transition-colors
            {{ $isAdmin ? 'bg-violet-100 dark:bg-violet-500/10 text-violet-700 dark:text-violet-400 border border-violet-200 dark:border-violet-500/20' : 'bg-amber-100 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20' }}">
            {{ $isAdmin ? 'Admin' : 'Penjaga' }}
        </span>
    </div>

    @if($isAdmin)
        <p class="px-3 pt-2 pb-1 text-[10px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest transition-colors">Dashboard</p>
        <x-sidebar-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="home">
            Dashboard
        </x-sidebar-link>

        <p class="px-3 pt-5 pb-1 text-[10px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest transition-colors">Pendakian</p>
        <x-sidebar-link :href="route('admin.pendakian.index')" :active="request()->routeIs('admin.pendakian.index', 'admin.pendakian.show')" icon="mountain">
            Data Pendaki
        </x-sidebar-link>
        <x-sidebar-link :href="route('admin.pendakian.create')" :active="request()->routeIs('admin.pendakian.create')" icon="plus">
            Registrasi Baru
        </x-sidebar-link>

        <p class="px-3 pt-5 pb-1 text-[10px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest transition-colors">Master Data</p>
        <x-sidebar-link :href="route('admin.kolom-pendaki.index')" :active="request()->routeIs('admin.kolom-pendaki.*')" icon="form">
            Kolom Pendaki
        </x-sidebar-link>
        <x-sidebar-link :href="route('admin.master-barang.index')" :active="request()->routeIs('admin.master-barang.*')" icon="box">
            Barang Bawaan
        </x-sidebar-link>

        <p class="px-3 pt-5 pb-1 text-[10px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest transition-colors">Sistem</p>
        <x-sidebar-link :href="route('admin.trash.index')" :active="request()->routeIs('admin.trash.*')" icon="trash">
            Sampah
        </x-sidebar-link>
        <x-sidebar-link :href="route('admin.activity-log.index')" :active="request()->routeIs('admin.activity-log.*')" icon="log">
            Activity Log
        </x-sidebar-link>
        <x-sidebar-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="users">
            Manajemen User
        </x-sidebar-link>
        <x-sidebar-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" icon="settings">
            Pengaturan
        </x-sidebar-link>
    @endif

    @if($isPenjaga)
        <p class="px-3 pt-2 pb-1 text-[10px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest transition-colors">Dashboard</p>
        <x-sidebar-link :href="route('penjaga.dashboard')" :active="request()->routeIs('penjaga.dashboard')" icon="home">
            Dashboard
        </x-sidebar-link>

        <p class="px-3 pt-5 pb-1 text-[10px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest transition-colors">Pendakian</p>
        <x-sidebar-link :href="route('penjaga.pendakian.create')" :active="request()->routeIs('penjaga.pendakian.create')" icon="plus">
            Registrasi Baru
        </x-sidebar-link>
    @endif
</nav>

{{-- User section --}}
<div class="border-t border-gray-200 dark:border-gray-800/50 p-3 transition-colors duration-300">
    <div class="flex items-center gap-3 px-3 py-2">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-sm font-medium text-gray-900 dark:text-gray-200 truncate transition-colors">{{ auth()->user()->name }}</p>
            <p class="text-[10px] text-gray-500 dark:text-gray-400 truncate transition-colors">{{ auth()->user()->email }}</p>
        </div>
    </div>
</div>

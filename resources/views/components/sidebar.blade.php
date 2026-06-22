@props(['active' => false])

@php
    $isAdmin = auth()->user()->role === 'admin';
    $isPenjaga = auth()->user()->role === 'penjaga';
@endphp

{{-- Desktop Sidebar --}}
<aside x-show="sidebarOpen"
       x-transition:enter="transition-transform ease-out duration-300"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition-transform ease-in duration-200"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full"
       class="hidden lg:flex lg:flex-col fixed inset-y-0 left-0 w-64 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800/50 transition-colors duration-300 z-30"
       style="display: none;">
    @include('components.sidebar-content')
</aside>

{{-- Mobile Sidebar --}}
<aside x-show="sidebarMobile"
       x-transition:enter="transition-transform ease-out duration-300"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition-transform ease-in duration-200"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full"
       class="lg:hidden fixed inset-y-0 left-0 w-72 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800/50 transition-colors duration-300 z-50 flex flex-col"
       style="display: none;">
    @include('components.sidebar-content')
</aside>

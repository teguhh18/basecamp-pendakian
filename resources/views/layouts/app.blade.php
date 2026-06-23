<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{
    darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
}" x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? ($settings['app_name'] ?? config('app.name', 'Basecamp Pendakian')) }}</title>
        <meta name="description" content="{{ $settings['app_description'] ?? 'Dashboard Sistem Manajemen Basecamp Pendakian' }}">

        {{-- Favicon --}}
        @if(!empty($settings['app_favicon']) && Storage::disk('public')->exists($settings['app_favicon']))
            <link rel="icon" href="{{ Storage::disk('public')->url($settings['app_favicon']) }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 transition-colors duration-300">
        <div x-data="{
            sidebarOpen: window.innerWidth >= 1024,
            sidebarMobile: false,
            init() {
                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 1024) {
                        this.sidebarMobile = false;
                        this.sidebarOpen = true;
                    }
                });
            }
        }" class="min-h-screen flex">

            {{-- Mobile Sidebar Overlay --}}
            <div x-show="sidebarMobile"
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="sidebarMobile = false"
                 class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden"
                 style="display: none;"></div>

            {{-- Sidebar --}}
            <x-sidebar />

            {{-- Main Content --}}
            <div class="flex-1 flex flex-col min-h-screen transition-all duration-300"
                 :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-0'">

                {{-- Top Navbar --}}
                <x-navbar />

                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="px-4 sm:px-6 lg:px-8 pt-4">
                        <x-alert type="success" :message="session('success')" />
                    </div>
                @endif

                @if(session('error'))
                    <div class="px-4 sm:px-6 lg:px-8 pt-4">
                        <x-alert type="error" :message="session('error')" />
                    </div>
                @endif

                {{-- Page Header --}}
                @isset($header)
                    <header class="px-4 sm:px-6 lg:px-8 pt-6 pb-2">
                        {{ $header }}
                    </header>
                @endisset

                {{-- Page Content --}}
                <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
                    {{ $slot }}
                </main>

                {{-- Footer --}}
                <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-gray-200 dark:border-gray-800/50 transition-colors duration-300">
                    <p class="text-center text-xs text-gray-500 dark:text-gray-600 transition-colors duration-300">&copy; {{ date('Y') }} {{ $settings['footer_copyright'] ?? 'Basecamp Pendakian' }}. All rights reserved.</p>
                    @if(!empty($settings['footer_text']))
                    <p class="text-center text-xs text-gray-400 dark:text-gray-500 mt-1 transition-colors duration-300">{{ $settings['footer_text'] }}</p>
                    @endif
                </footer>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>

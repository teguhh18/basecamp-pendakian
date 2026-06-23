<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{
    darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
}" x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $settings['app_name'] ?? config('app.name', 'Basecamp Pendakian') }} — Login</title>
        <meta name="description" content="{{ $settings['app_description'] ?? 'Sistem Manajemen Basecamp Pendakian — Login ke dashboard administrasi' }}">
        @if(!empty($settings['app_favicon']) && Storage::disk('public')->exists($settings['app_favicon']))
            <link rel="icon" href="{{ Storage::disk('public')->url($settings['app_favicon']) }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)">
            {{-- Left side - Decorative Panel (hidden on mobile) --}}
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900">
                {{-- Animated mountain pattern --}}
                <div class="absolute inset-0 opacity-10">
                    <svg class="w-full h-full" viewBox="0 0 800 600" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 600L200 200L350 400L500 100L650 350L800 150V600H0Z" fill="white" opacity="0.1"/>
                        <path d="M0 600L150 300L300 450L450 150L600 400L800 200V600H0Z" fill="white" opacity="0.05"/>
                    </svg>
                </div>

                {{-- Floating particles --}}
                <div class="absolute inset-0">
                    <div class="absolute top-20 left-20 w-2 h-2 bg-emerald-400 rounded-full animate-pulse opacity-60"></div>
                    <div class="absolute top-40 right-32 w-3 h-3 bg-teal-300 rounded-full animate-pulse opacity-40" style="animation-delay: 1s;"></div>
                    <div class="absolute bottom-32 left-40 w-2 h-2 bg-emerald-300 rounded-full animate-pulse opacity-50" style="animation-delay: 2s;"></div>
                    <div class="absolute top-60 left-60 w-1.5 h-1.5 bg-white rounded-full animate-pulse opacity-30" style="animation-delay: 0.5s;"></div>
                    <div class="absolute bottom-48 right-20 w-2.5 h-2.5 bg-teal-400 rounded-full animate-pulse opacity-40" style="animation-delay: 1.5s;"></div>
                </div>

                {{-- Content --}}
                <div class="relative z-10 flex flex-col justify-center px-12 xl:px-16"
                     x-show="loaded"
                     x-transition:enter="transition ease-out duration-700 delay-300"
                     x-transition:enter-start="opacity-0 -translate-x-8"
                     x-transition:enter-end="opacity-100 translate-x-0">

                    {{-- Logo / Mountain Icon --}}
                    <div class="mb-8">
                        @if(!empty($settings['app_logo']) && Storage::disk('public')->exists($settings['app_logo']))
                            <img src="{{ Storage::disk('public')->url($settings['app_logo']) }}" alt="Logo" class="w-16 h-16 object-contain rounded-2xl border border-white/20">
                        @else
                            <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20">
                                <svg class="w-8 h-8 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21L9 9l4 6 4-8 4 14H3z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 7l1-2 1 2"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <h1 class="text-4xl xl:text-5xl font-bold text-white leading-tight mb-4">
                        {{ $settings['app_name'] ?? 'Basecamp' }}
                        <span class="block text-emerald-300">Pendakian</span>
                    </h1>
                    <p class="text-lg text-emerald-100/70 max-w-md leading-relaxed">
                        Sistem manajemen registrasi pendaki, logistik, dan monitoring kegiatan pendakian gunung secara real-time.
                    </p>

                    {{-- Feature highlights --}}
                    <div class="mt-10 space-y-4">
                        <div class="flex items-center gap-3 text-emerald-100/60">
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-sm">Registrasi Pendaki Cepat & Otomatis</span>
                        </div>
                        <div class="flex items-center gap-3 text-emerald-100/60">
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <span class="text-sm">Monitoring Logistik & Barang Bawaan</span>
                        </div>
                        <div class="flex items-center gap-3 text-emerald-100/60">
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <span class="text-sm">Sistem Denda & Audit Trail Lengkap</span>
                        </div>
                    </div>
                </div>

                {{-- Bottom gradient --}}
                <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-emerald-950/50 to-transparent"></div>
            </div>

            {{-- Right side - Login Form --}}
            <div class="flex-1 flex flex-col justify-center items-center px-6 sm:px-12 bg-white dark:bg-gray-950 transition-colors duration-300">
                {{-- Theme toggle --}}
                <div class="absolute top-4 right-4 z-20">
                    <button @click="darkMode = !darkMode" class="p-2 text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-all" title="Toggle Theme">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                </div>

                {{-- Mobile logo --}}
                <div class="lg:hidden mb-8 text-center"
                     x-show="loaded"
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 -translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="inline-flex items-center gap-3 mb-4">
                        @if(!empty($settings['app_logo']) && Storage::disk('public')->exists($settings['app_logo']))
                            <img src="{{ Storage::disk('public')->url($settings['app_logo']) }}" alt="Logo" class="w-10 h-10 object-contain rounded-xl border border-emerald-500/30">
                        @else
                            <div class="w-10 h-10 bg-emerald-600/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-emerald-500/30">
                                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21L9 9l4 6 4-8 4 14H3z"/>
                                </svg>
                            </div>
                        @endif
                        <span class="text-xl font-bold text-gray-900 dark:text-white">{{ $settings['app_name'] ?? 'Basecamp' }} <span class="text-emerald-500 dark:text-emerald-400">Pendakian</span></span>
                    </div>
                </div>

                <div class="w-full max-w-md"
                     x-show="loaded"
                     x-transition:enter="transition ease-out duration-700 delay-200"
                     x-transition:enter-start="opacity-0 translate-y-8"
                     x-transition:enter-end="opacity-100 translate-y-0">
                    {{ $slot }}
                </div>

                {{-- Footer --}}
                <div class="mt-8 text-center text-xs text-gray-600 dark:text-gray-500">
                    &copy; {{ date('Y') }} {{ $settings['footer_copyright'] ?? 'Basecamp Pendakian' }}. All rights reserved.
                </div>
            </div>
        </div>
    </body>
</html>

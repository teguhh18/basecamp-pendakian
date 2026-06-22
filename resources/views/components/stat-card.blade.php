@props(['label', 'value', 'icon' => 'chart', 'color' => 'emerald', 'trend' => null])

@php
    $colorMap = [
        'emerald' => ['bg' => 'bg-emerald-100 dark:bg-emerald-500/10', 'text' => 'text-emerald-600 dark:text-emerald-400', 'border' => 'border-emerald-200 dark:border-emerald-500/20'],
        'blue' => ['bg' => 'bg-blue-100 dark:bg-blue-500/10', 'text' => 'text-blue-600 dark:text-blue-400', 'border' => 'border-blue-200 dark:border-blue-500/20'],
        'amber' => ['bg' => 'bg-amber-100 dark:bg-amber-500/10', 'text' => 'text-amber-600 dark:text-amber-400', 'border' => 'border-amber-200 dark:border-amber-500/20'],
        'violet' => ['bg' => 'bg-violet-100 dark:bg-violet-500/10', 'text' => 'text-violet-600 dark:text-violet-400', 'border' => 'border-violet-200 dark:border-violet-500/20'],
        'red' => ['bg' => 'bg-red-100 dark:bg-red-500/10', 'text' => 'text-red-600 dark:text-red-400', 'border' => 'border-red-200 dark:border-red-500/20'],
    ];
    $c = $colorMap[$color] ?? $colorMap['emerald'];
@endphp

<div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800/50 rounded-2xl p-5 hover:border-gray-300 dark:hover:border-gray-700/50 shadow-sm dark:shadow-none transition-all duration-300 group">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider transition-colors">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white tabular-nums transition-colors">{{ $value }}</p>
            @if($trend)
                <p class="mt-1 text-xs {{ str_starts_with($trend, '+') ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }} transition-colors">{{ $trend }}</p>
            @endif
        </div>
        <div class="w-11 h-11 rounded-xl {{ $c['bg'] }} {{ $c['border'] }} border flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
            @switch($icon)
                @case('users')
                    <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    @break
                @case('mountain')
                    <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21L9 9l4 6 4-8 4 14H3z"/></svg>
                    @break
                @case('arrow-up')
                    <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    @break
                @case('arrow-down')
                    <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    @break
                @case('money')
                    <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @break
                @default
                    <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            @endswitch
        </div>
    </div>
</div>

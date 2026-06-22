@props(['type' => 'success', 'message'])

@php
    $type = in_array($type, ['success', 'error', 'danger', 'warning', 'info']) ? $type : 'info';
    if ($type === 'danger') $type = 'error';

    $colors = [
        'success' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-800 dark:text-emerald-400 border-emerald-300 dark:border-emerald-500/30 ring-1 ring-emerald-500/10 dark:ring-emerald-500/20',
        'error'   => 'bg-red-50 dark:bg-red-500/10 text-red-800 dark:text-red-400 border-red-300 dark:border-red-500/30 ring-1 ring-red-500/10 dark:ring-red-500/20',
        'warning' => 'bg-amber-50 dark:bg-amber-500/10 text-amber-800 dark:text-amber-400 border-amber-300 dark:border-amber-500/30 ring-1 ring-amber-500/10 dark:ring-amber-500/20',
        'info'    => 'bg-blue-50 dark:bg-blue-500/10 text-blue-800 dark:text-blue-400 border-blue-300 dark:border-blue-500/30 ring-1 ring-blue-500/10 dark:ring-blue-500/20',
    ];
    $icons = [
        'success' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'error'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
        'info'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    ];
    $closeHover = [
        'success' => 'hover:bg-emerald-500/10 dark:hover:bg-emerald-500/20',
        'error'   => 'hover:bg-red-500/10 dark:hover:bg-red-500/20',
        'warning' => 'hover:bg-amber-500/10 dark:hover:bg-amber-500/20',
        'info'    => 'hover:bg-blue-500/10 dark:hover:bg-blue-500/20',
    ];
@endphp

<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 -translate-y-2"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 -translate-y-2"
     class="flex items-center gap-3 px-4 py-3 rounded-xl border {{ $colors[$type] }}">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icons[$type] !!}</svg>
    <p class="text-sm flex-1">{{ $message }}</p>
    <button @click="show = false" class="p-1 {{ $closeHover[$type] }} rounded-lg transition-colors flex-shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>

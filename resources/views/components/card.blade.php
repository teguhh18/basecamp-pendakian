@props(['padding' => true])

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800/50 rounded-2xl shadow-sm dark:shadow-lg shadow-gray-200/50 dark:shadow-black/10 transition-colors duration-300' . ($padding ? ' p-5 sm:p-6' : '')]) }}>
    @isset($header)
        <div class="flex items-center justify-between mb-5 pb-4 border-b border-gray-200 dark:border-gray-800/50 transition-colors duration-300">
            {{ $header }}
        </div>
    @endisset

    {{ $slot }}
</div>

<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Activity Log</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Riwayat semua aktivitas pengguna dalam sistem</p>
    </x-slot>

    <x-card :padding="false">
        @if($logs->isEmpty())
            <div class="text-center py-12 px-6">
                <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-gray-500">Belum ada aktivitas tercatat</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="data-table" id="table-activity-log">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Model</th>
                            <th>Deskripsi</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td class="text-gray-500">{{ $logs->firstItem() + $loop->index }}</td>
                                <td class="text-xs text-gray-600 dark:text-gray-400 whitespace-nowrap transition-colors">
                                    <div>{{ $log->created_at->format('d M Y') }}</div>
                                    <div class="text-gray-400 dark:text-gray-600 transition-colors">{{ $log->created_at->format('H:i:s') }}</div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg flex items-center justify-center text-[10px] font-bold flex-shrink-0
                                            {{ $log->causer ? ($log->causer->role === 'admin' ? 'bg-violet-100 text-violet-700 border border-violet-200 dark:bg-violet-500/10 dark:text-violet-400 dark:border-violet-500/20' : 'bg-amber-100 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20') : 'bg-gray-100 text-gray-500 border border-gray-200 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-700' }}">
                                            @if($log->causer)
                                                {{ strtoupper(substr($log->causer->name, 0, 1)) }}
                                            @else
                                                S
                                            @endif
                                        </div>
                                        <span class="text-sm text-gray-700 dark:text-gray-300 whitespace-nowrap transition-colors">{{ $log->causer?->name ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <x-badge :type="$log->event === 'created' ? 'success' : ($log->event === 'deleted' ? 'danger' : 'info')">
                                        {{ $log->event ?? 'unknown' }}
                                    </x-badge>
                                </td>
                                <td class="text-xs text-gray-600 dark:text-gray-400 whitespace-nowrap transition-colors">{{ class_basename($log->subject_type ?? '') }}</td>
                                <td class="text-sm text-gray-600 dark:text-gray-400 transition-colors">
                                    <span class="line-clamp-1 max-w-[200px] block">{{ $log->description }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center justify-end" x-data>
                                        <button @click="$dispatch('open-modal', 'log-detail-{{ $log->id }}')" class="btn-icon" title="Detail" id="btn-detail-log-{{ $log->id }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-5 sm:px-6 py-4 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
                {{ $logs->links() }}
            </div>
        @endif
    </x-card>

    {{-- Detail Modals (outside the table) --}}
    @if($logs->isNotEmpty())
        @foreach($logs as $log)
            <x-modal name="log-detail-{{ $log->id }}" title="Detail Activity Log" maxWidth="xl">
                <div class="space-y-4">
                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-gray-50 dark:bg-gray-800/40 rounded-xl transition-colors">
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1 transition-colors">User</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white transition-colors">{{ $log->causer?->name ?? 'System' }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 dark:bg-gray-800/40 rounded-xl transition-colors">
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1 transition-colors">Event</p>
                            <div class="mt-0.5">
                                <x-badge :type="$log->event === 'created' ? 'success' : ($log->event === 'deleted' ? 'danger' : 'info')">
                                    {{ $log->event ?? 'unknown' }}
                                </x-badge>
                            </div>
                        </div>
                        <div class="p-3 bg-gray-50 dark:bg-gray-800/40 rounded-xl transition-colors">
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1 transition-colors">Model</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300 transition-colors">{{ class_basename($log->subject_type ?? '') }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-600 transition-colors">ID: {{ $log->subject_id ?? '-' }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 dark:bg-gray-800/40 rounded-xl transition-colors">
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1 transition-colors">Waktu</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300 transition-colors">{{ $log->created_at->format('d M Y, H:i:s') }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-600 transition-colors">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="p-3 bg-gray-50 dark:bg-gray-800/40 rounded-xl transition-colors">
                        <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1 transition-colors">Deskripsi</p>
                        <p class="text-sm text-gray-700 dark:text-gray-300 transition-colors">{{ $log->description }}</p>
                    </div>

                    {{-- Attribute Changes --}}
                    @if($log->properties && ($log->properties->has('old') || $log->properties->has('attributes')))
                        <div class="p-3 bg-gray-50 dark:bg-gray-800/40 rounded-xl transition-colors">
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-2 transition-colors">Detail Perubahan</p>

                            @if($log->properties->has('attributes'))
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="border-b border-gray-200 dark:border-gray-700/50 transition-colors">
                                                <th class="text-left text-xs text-gray-600 dark:text-gray-500 font-medium pb-2 pr-4 transition-colors">Field</th>
                                                @if($log->properties->has('old'))
                                                    <th class="text-left text-xs text-gray-600 dark:text-gray-500 font-medium pb-2 pr-4 transition-colors">Sebelum</th>
                                                @endif
                                                <th class="text-left text-xs text-gray-600 dark:text-gray-500 font-medium pb-2 transition-colors">Sesudah</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800/30 transition-colors">
                                            @foreach($log->properties['attributes'] as $key => $value)
                                                <tr>
                                                    <td class="py-2 pr-4 text-gray-500 dark:text-gray-400 font-mono text-xs transition-colors">{{ $key }}</td>
                                                    @if($log->properties->has('old') && isset($log->properties['old'][$key]))
                                                        <td class="py-2 pr-4 text-red-500/70 dark:text-red-400/70 line-through text-xs transition-colors">
                                                            {{ is_array($log->properties['old'][$key]) ? json_encode($log->properties['old'][$key]) : $log->properties['old'][$key] }}
                                                        </td>
                                                    @elseif($log->properties->has('old'))
                                                        <td class="py-2 pr-4 text-gray-400 dark:text-gray-600 transition-colors">-</td>
                                                    @endif
                                                    <td class="py-2 text-emerald-600 dark:text-emerald-400 text-xs transition-colors">
                                                        {{ is_array($value) ? json_encode($value) : $value }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="p-3 bg-gray-50 dark:bg-gray-800/40 rounded-xl transition-colors">
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-1 transition-colors">Detail Perubahan</p>
                            <p class="text-sm text-gray-500 italic transition-colors">Tidak ada detail perubahan</p>
                        </div>
                    @endif
                </div>

                <x-slot name="footer">
                    <button type="button" @click="show = false" class="btn-secondary btn-sm">Tutup</button>
                </x-slot>
            </x-modal>
        @endforeach
    @endif
</x-app-layout>

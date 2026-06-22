<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Sampah (Trash)</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Data yang sudah dihapus — pulihkan atau hapus permanen</p>
    </x-slot>

    {{-- Tab Navigation --}}
    <div class="flex gap-1 mb-6 overflow-x-auto pb-2" x-data="{ activeTab: '{{ $activeTab }}' }">
        @foreach($trashedData as $key => $data)
            <a href="{{ route('admin.trash.index', ['tab' => $key]) }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all
               {{ $activeTab === $key ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-800/50' }}">
                {{ $data['label'] }}
                @if($data['count'] > 0)
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-[10px] font-bold
                        {{ $activeTab === $key ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400' }}">
                        {{ $data['count'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- Trashed Content --}}
    @php $currentData = $trashedData[$activeTab] ?? null; @endphp

    @if($currentData)
        <x-card :padding="false">
            @if($currentData['items']->isEmpty())
                <div class="text-center py-12 px-6">
                    <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <p class="text-gray-500">Tidak ada data terhapus untuk {{ $currentData['label'] }}</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Info</th>
                                <th>Dihapus Pada</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($currentData['items'] as $item)
                                <tr>
                                    <td class="text-gray-500 dark:text-gray-500 font-mono text-xs">#{{ $item->id }}</td>
                                    <td class="text-gray-900 dark:text-white transition-colors">
                                        @switch($activeTab)
                                            @case('pendakian')
                                                {{ $item->kode_pendakian ?? '-' }}
                                                @break
                                            @case('pendaki')
                                                {{ $item->nama_lengkap ?? '-' }}
                                                @break
                                            @case('kolom_pendaki')
                                                {{ $item->label ?? '-' }} <span class="text-gray-500 text-xs">({{ $item->nama_kolom }})</span>
                                                @break
                                            @case('master_barang_bawaan')
                                                {{ $item->nama_barang ?? '-' }}
                                                @break
                                            @default
                                                {{ $item->id }}
                                        @endswitch
                                    </td>
                                    <td class="text-xs text-gray-600 dark:text-gray-400 transition-colors">{{ $item->deleted_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        <div class="flex items-center justify-end gap-2">
                                            <form action="{{ route('admin.trash.restore', [$activeTab, $item->id]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-secondary btn-sm">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                    Pulihkan
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.trash.forceDelete', [$activeTab, $item->id]) }}" method="POST" onsubmit="return confirm('PERINGATAN: Data akan dihapus PERMANEN dan tidak bisa dikembalikan. Lanjutkan?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-danger btn-sm">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    Hapus Permanen
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>
    @endif
</x-app-layout>

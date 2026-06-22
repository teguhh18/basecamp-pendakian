<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Dashboard Admin</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Ringkasan aktivitas dan statistik basecamp</p>
    </x-slot>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <x-stat-card label="Pendakian Hari Ini" :value="$stats['pendakian_hari_ini']" icon="mountain" color="emerald" />
        <x-stat-card label="Pendaki Aktif (Naik)" :value="$stats['pendaki_aktif']" icon="arrow-up" color="blue" />
        <x-stat-card label="Total Pendakian" :value="$stats['total_pendakian']" icon="users" color="violet" />
        <x-stat-card label="Total Denda" :value="'Rp ' . number_format($stats['total_denda'], 0, ',', '.')" icon="money" color="red" />
        <x-stat-card label="Barang Bawaan Aktif" :value="$stats['total_barang']" icon="chart" color="amber" />
        <x-stat-card label="Kolom Form Aktif" :value="$stats['total_kolom']" icon="chart" color="emerald" />
    </div>

    {{-- Quick Action: Pendakian --}}
    <div class="mb-6 p-4 bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-500/5 dark:to-teal-500/5 border border-emerald-200 dark:border-emerald-500/20 rounded-2xl transition-colors">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-sm font-semibold text-emerald-700 dark:text-emerald-400 transition-colors">Kelola Pendakian</h3>
                <p class="text-xs text-emerald-600 dark:text-emerald-500 mt-0.5 transition-colors">Data pendaki yang naik dan turun, proses checkout, dan kelola denda</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.pendakian.index') }}" class="btn-secondary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Lihat Data Pendaki
                </a>
                <a href="{{ route('admin.pendakian.create') }}" class="btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Registrasi Baru
                </a>
            </div>
        </div>
    </div>

    {{-- Recent Pendakian --}}
    <x-card>
        <x-slot name="header">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white transition-colors">Pendakian Terbaru</h2>
        </x-slot>

        @if($recentPendakian->isEmpty())
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21L9 9l4 6 4-8 4 14H3z"/>
                </svg>
                <p class="text-gray-500">Belum ada data pendakian</p>
            </div>
        @else
            <div class="overflow-x-auto -mx-5 sm:-mx-6">
                <table class="data-table min-w-full">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tipe</th>
                            <th>Jumlah Pendaki</th>
                            <th>Petugas</th>
                            <th>Waktu Naik</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPendakian as $item)
                            <tr>
                                <td class="font-mono text-emerald-600 dark:text-emerald-400 text-xs transition-colors">{{ $item->kode_pendakian }}</td>
                                <td><x-badge :type="$item->tipe_perjalanan === 'kelompok' ? 'info' : 'default'">{{ ucfirst($item->tipe_perjalanan) }}</x-badge></td>
                                <td class="text-gray-700 dark:text-gray-300 transition-colors">{{ $item->pendaki->count() }} orang</td>
                                <td class="text-gray-700 dark:text-gray-300 transition-colors">{{ $item->petugas->name ?? '-' }}</td>
                                <td class="text-xs text-gray-500 dark:text-gray-400 transition-colors">{{ $item->waktu_naik?->format('d M Y, H:i') }}</td>
                                <td><x-badge :type="$item->status">{{ ucfirst($item->status) }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-app-layout>

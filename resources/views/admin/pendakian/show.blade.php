<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pendakian.index') }}" class="btn-icon">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">{{ $pendakian->kode_pendakian }}</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Detail pendakian</p>
            </div>
            <x-badge :type="$pendakian->status" class="ml-2">{{ ucfirst($pendakian->status) }}</x-badge>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Info Pendakian --}}
        <div class="lg:col-span-1">
            <x-card>
                <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider mb-4 transition-colors">Informasi</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-500 transition-colors">Kode</dt>
                        <dd class="text-emerald-600 dark:text-emerald-400 font-mono transition-colors">{{ $pendakian->kode_pendakian }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-500 transition-colors">Tipe</dt>
                        <dd class="text-gray-800 dark:text-gray-200 transition-colors">{{ ucfirst($pendakian->tipe_perjalanan) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-500 transition-colors">Status</dt>
                        <dd><x-badge :type="$pendakian->status">{{ ucfirst($pendakian->status) }}</x-badge></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-500 transition-colors">Petugas</dt>
                        <dd class="text-gray-800 dark:text-gray-200 transition-colors">{{ $pendakian->petugas?->name ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500 dark:text-gray-500 transition-colors">Waktu Naik</dt>
                        <dd class="text-gray-800 dark:text-gray-200 transition-colors">{{ $pendakian->waktu_naik?->format('d M Y, H:i') }}</dd>
                    </div>
                    @if($pendakian->waktu_turun)
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-500 transition-colors">Waktu Turun</dt>
                            <dd class="text-gray-800 dark:text-gray-200 transition-colors">{{ $pendakian->waktu_turun->format('d M Y, H:i') }}</dd>
                        </div>
                    @endif
                    @if($pendakian->nominal_denda > 0)
                        <div class="pt-3 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
                            <div class="flex justify-between">
                                <dt class="text-red-600 dark:text-red-400 font-semibold transition-colors">Denda</dt>
                                <dd class="text-red-600 dark:text-red-400 font-bold transition-colors">Rp {{ number_format($pendakian->nominal_denda, 0, ',', '.') }}</dd>
                            </div>
                            @if($pendakian->keterangan_denda)
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-500 transition-colors">{{ $pendakian->keterangan_denda }}</p>
                            @endif
                        </div>
                    @endif
                </dl>
            </x-card>
        </div>

        <div class="lg:col-span-2 space-y-6">
            {{-- Pendaki List --}}
            <x-card>
                <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider mb-4 transition-colors">
                    Daftar Pendaki ({{ $pendakian->pendaki->count() }})
                </h3>
                <div class="space-y-4">
                    @foreach($pendakian->pendaki as $p)
                        <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/30 border border-gray-200 dark:border-gray-800/50 transition-colors">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-gray-900 dark:text-white font-medium transition-colors">{{ $p->nama_lengkap }}</span>
                                @if($p->is_ketua) <x-badge type="warning">Ketua</x-badge> @endif
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mb-2 transition-colors">📱 {{ $p->nomor_telepon }}</p>

                            @if($p->nilaiKolom->isNotEmpty())
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 pt-3 border-t border-gray-200 dark:border-gray-700/50 transition-colors">
                                    @foreach($p->nilaiKolom as $nilai)
                                        @if($nilai->kolomPendaki)
                                            <div class="text-xs">
                                                <span class="text-gray-500 dark:text-gray-500 transition-colors">{{ $nilai->kolomPendaki->label }}:</span>
                                                <span class="text-gray-700 dark:text-gray-300 ml-1 transition-colors">{{ $nilai->nilai_text ?? '-' }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-card>

            {{-- Logistik --}}
            <x-card :padding="false">
                <div class="px-5 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-800/50 transition-colors">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider transition-colors">
                        Barang Bawaan ({{ $pendakian->logistik->count() }})
                    </h3>
                </div>
                @if($pendakian->logistik->isEmpty())
                    <div class="px-5 sm:px-6 py-6 text-center text-sm text-gray-500">Tidak ada barang bawaan tercatat</div>
                @else
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th class="text-center">Bawa</th>
                                <th class="text-center">Turun</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendakian->logistik as $l)
                                <tr>
                                    <td>
                                        {{ $l->nama_barang }}
                                        @if($l->isCustom()) <span class="text-[10px] text-amber-400 ml-1">(custom)</span> @endif
                                    </td>
                                    <td class="text-center">{{ $l->jumlah_bawa }}</td>
                                    <td class="text-center">{{ $l->jumlah_turun }}</td>
                                    <td class="text-center">
                                        @if($pendakian->status === 'naik')
                                            <span class="text-gray-400 dark:text-gray-500 text-xs transition-colors">—</span>
                                        @elseif($l->jumlah_bawa === $l->jumlah_turun)
                                            <span class="text-emerald-600 dark:text-emerald-400 text-xs transition-colors">✓ OK</span>
                                        @else
                                            <span class="text-red-600 dark:text-red-400 text-xs font-semibold transition-colors">⚠ Selisih {{ $l->jumlah_bawa - $l->jumlah_turun }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </x-card>
        </div>
    </div>
</x-app-layout>

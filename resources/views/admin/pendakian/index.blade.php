<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Data Pendaki</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Kelola pendaki yang naik dan turun</p>
            </div>
            <a href="{{ route('admin.pendakian.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Registrasi Baru
            </a>
        </div>
    </x-slot>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <x-stat-card label="Pendakian Aktif" :value="$stats['aktif']" icon="mountain" color="emerald" />
        <x-stat-card label="Pendaki Aktif" :value="$stats['total_pendaki_aktif']" icon="users" color="blue" />
        <x-stat-card label="Selesai Hari Ini" :value="$stats['selesai_hari_ini']" icon="arrow-down" color="violet" />
        <x-stat-card label="Denda Hari Ini" :value="'Rp ' . number_format($stats['total_denda_hari_ini'], 0, ',', '.')" icon="money" color="red" />
    </div>

    {{-- Tab Navigation --}}
    <div class="flex gap-1 mb-6 overflow-x-auto pb-2">
        <a href="{{ route('admin.pendakian.index', ['tab' => 'aktif']) }}"
           class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all border
           {{ $activeTab === 'aktif' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-800/50' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
            Pendaki Aktif
            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-[10px] font-bold
                  {{ $activeTab === 'aktif' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400' }}">
                {{ $stats['aktif'] }}
            </span>
        </a>

        <a href="{{ route('admin.pendakian.index', ['tab' => 'riwayat']) }}"
           class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all border
           {{ $activeTab === 'riwayat' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-800/50' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
            Riwayat Pendakian
            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-[10px] font-bold
                  {{ $activeTab === 'riwayat' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400' }}">
                {{ $stats['riwayat'] }}
            </span>
        </a>
    </div>

    {{-- Tab Content: Pendaki Aktif --}}
    @if($activeTab === 'aktif')
        <x-card :padding="false">
                @if($pendakianAktif->isEmpty())
                    <div class="text-center py-12 px-6">
                        <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                        </svg>
                        <p class="text-gray-500 mb-2">Tidak ada pendaki yang sedang naik</p>
                        <p class="text-xs text-gray-600">Pendaki baru bisa didaftarkan melalui tombol "Registrasi Baru"</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-200 dark:divide-gray-800/30 transition-colors">
                        @foreach($pendakianAktif as $item)
                            <div class="px-5 sm:px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800/20 transition-colors" x-data="{ showDetail: false }">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono text-sm font-semibold text-emerald-600 dark:text-emerald-400 transition-colors">{{ $item->kode_pendakian }}</span>
                                            <x-badge :type="$item->tipe_perjalanan === 'kelompok' ? 'info' : 'default'">{{ ucfirst($item->tipe_perjalanan) }}</x-badge>
                                            <x-badge type="naik">⬆ Naik</x-badge>
                                        </div>
                                        <div class="mt-1.5 flex items-center gap-4 text-xs text-gray-600 dark:text-gray-400 transition-colors">
                                            <span>{{ $item->pendaki->count() }} pendaki</span>
                                            <span>{{ $item->logistik->count() }} barang</span>
                                            <span>{{ $item->waktu_naik?->format('d M Y, H:i') }}</span>
                                        </div>

                                        {{-- Climber names --}}
                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                            @foreach($item->pendaki as $p)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs {{ $p->is_ketua ? 'bg-amber-100 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                                                    {{ $p->nama_lengkap }}
                                                    @if($p->is_ketua) <span class="ml-1 text-[10px]">👑</span> @endif
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <a href="{{ route('admin.pendakian.show', $item) }}" class="btn-secondary btn-sm">Detail</a>
                                        <button @click="$dispatch('open-modal', 'checkout-{{ $item->id }}')" class="btn-warning btn-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                                            Proses Turun
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Checkout Modal --}}
                            <x-modal name="checkout-{{ $item->id }}" maxWidth="2xl" title="Proses Turun — {{ $item->kode_pendakian }}">
                                <form action="{{ route('admin.pendakian.checkout', $item) }}" method="POST" enctype="multipart/form-data"
                                      x-data="{
                                          logistik: @js($item->logistik->map(fn($l) => [
                                              'id' => $l->id,
                                              'nama' => $l->nama_barang,
                                              'jumlah_bawa' => $l->jumlah_bawa,
                                              'jumlah_turun' => $l->jumlah_bawa,
                                              'is_custom' => $l->isCustom(),
                                          ])),
                                          hasMismatch: false,
                                          nominalDenda: 0,
                                          submitting: false,
                                          checkMismatch() {
                                              this.hasMismatch = this.logistik.some(l => l.jumlah_bawa != l.jumlah_turun);
                                          }
                                      }"
                                      @submit="submitting = true">
                                    @csrf

                                    @if ($errors->any())
                                        <div class="mb-4 p-4 bg-red-500/10 border border-red-500/20 rounded-xl text-sm text-red-400">
                                            <ul class="list-disc pl-5">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    {{-- Member Confirmation --}}
                                    <div class="mb-5">
                                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 transition-colors">Konfirmasi Anggota</h4>
                                        <div class="space-y-2">
                                            @foreach($item->pendaki as $p)
                                                <label class="flex items-center gap-3 px-3 py-2 rounded-lg bg-gray-50 dark:bg-gray-800/30 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800/50 transition-colors">
                                                    <input type="checkbox" checked class="w-4 h-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-emerald-500 focus:ring-emerald-500/50">
                                                    <span class="text-sm text-gray-700 dark:text-gray-300 transition-colors">{{ $p->nama_lengkap }}</span>
                                                    @if($p->is_ketua) <x-badge type="warning">Ketua</x-badge> @endif
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- Equipment Comparison --}}
                                    <div class="mb-5">
                                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 transition-colors">Verifikasi Barang Bawaan</h4>
                                        @if($item->logistik->isEmpty())
                                            <p class="text-sm text-gray-500 dark:text-gray-500 transition-colors">Tidak ada barang bawaan tercatat</p>
                                        @else
                                            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800/50 transition-colors">
                                                <table class="w-full text-sm">
                                                    <thead>
                                                        <tr class="bg-gray-50 dark:bg-gray-800/30 transition-colors">
                                                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 dark:text-gray-400 transition-colors">Barang</th>
                                                            <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 transition-colors">Bawa</th>
                                                            <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 transition-colors">Turun</th>
                                                            <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 transition-colors">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template x-for="(item, index) in logistik" :key="item.id">
                                                            <tr class="border-t border-gray-200 dark:border-gray-800/30 transition-colors">
                                                                <td class="px-3 py-2">
                                                                    <span class="text-gray-800 dark:text-gray-200 transition-colors" x-text="item.nama"></span>
                                                                    <span x-show="item.is_custom" class="text-[10px] text-amber-600 dark:text-amber-400 ml-1 transition-colors">(custom)</span>
                                                                </td>
                                                                <td class="px-3 py-2 text-center text-gray-600 dark:text-gray-400 transition-colors" x-text="item.jumlah_bawa"></td>
                                                                <td class="px-3 py-2 text-center">
                                                                    <input type="hidden" :name="'logistik[' + index + '][id]'" :value="item.id">
                                                                    <input type="number" :name="'logistik[' + index + '][jumlah_turun]'"
                                                                        x-model.number="item.jumlah_turun" @input="checkMismatch()"
                                                                        min="0" :max="item.jumlah_bawa"
                                                                        class="w-16 px-2 py-1 text-center bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-gray-100 text-sm focus:ring-emerald-500/30 focus:border-emerald-500 transition-colors">
                                                                </td>
                                                                <td class="px-3 py-2 text-center">
                                                                    <span x-show="item.jumlah_bawa == item.jumlah_turun" class="text-emerald-600 dark:text-emerald-400 text-xs transition-colors">✓ OK</span>
                                                                    <span x-show="item.jumlah_bawa != item.jumlah_turun" class="text-red-600 dark:text-red-400 text-xs font-semibold transition-colors">⚠ Selisih</span>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Fine Section (conditional) --}}
                                    <div x-show="hasMismatch" x-transition class="mb-5 p-4 bg-red-50 dark:bg-red-500/5 border border-red-200 dark:border-red-500/20 rounded-xl space-y-4 transition-colors">
                                        <div class="flex items-center gap-2 text-red-600 dark:text-red-400 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            <span class="text-sm font-semibold">Terdapat ketidaksesuaian barang — Denda diperlukan</span>
                                        </div>
                                        <div>
                                            <label class="form-label">Nominal Denda (Rp)</label>
                                            <input type="number" name="nominal_denda" x-model="nominalDenda" min="0" class="form-input" placeholder="0">
                                        </div>
                                        <div>
                                            <label class="form-label">Keterangan Denda</label>
                                            <textarea name="keterangan_denda" rows="2" class="form-input" placeholder="Jelaskan alasan denda..."></textarea>
                                        </div>
                                        <div>
                                            <label class="form-label">Foto Bukti Denda</label>
                                            <input type="file" name="foto_bukti_denda" accept="image/*"
                                                class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-100 file:text-emerald-700 dark:file:bg-emerald-500/10 dark:file:text-emerald-400 hover:file:bg-emerald-200 dark:hover:file:bg-emerald-500/20 file:cursor-pointer transition-colors">
                                        </div>
                                    </div>

                                    {{-- Submit --}}
                                    <div class="flex items-center gap-3 pt-4 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
                                        <button type="submit" class="btn-primary" :disabled="submitting">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span x-text="submitting ? 'Memproses...' : 'Proses Turun'"></span>
                                        </button>
                                        <button type="button" @click="$dispatch('close-modal')" class="btn-secondary">Batal</button>
                                    </div>
                                </form>
                            </x-modal>
                        @endforeach
                    </div>
                @endif
            </x-card>
    @elseif($activeTab === 'riwayat')
        {{-- Tab Content: Riwayat Pendakian --}}
        <x-card :padding="false">
            @if($pendakianSelesai->isEmpty())
                <div class="text-center py-12 px-6">
                    <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                    <p class="text-gray-500 mb-2">Belum ada riwayat pendakian</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tipe</th>
                                <th>Jumlah Pendaki</th>
                                <th>Petugas</th>
                                <th>Waktu Naik</th>
                                <th>Waktu Turun</th>
                                <th>Denda</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendakianSelesai as $item)
                                <tr>
                                    <td class="font-mono text-emerald-600 dark:text-emerald-400 text-xs transition-colors">{{ $item->kode_pendakian }}</td>
                                    <td><x-badge :type="$item->tipe_perjalanan === 'kelompok' ? 'info' : 'default'">{{ ucfirst($item->tipe_perjalanan) }}</x-badge></td>
                                    <td class="text-gray-700 dark:text-gray-300 transition-colors">{{ $item->pendaki->count() }} orang</td>
                                    <td class="text-gray-700 dark:text-gray-300 transition-colors">{{ $item->petugas->name ?? '-' }}</td>
                                    <td class="text-xs text-gray-500 dark:text-gray-400 transition-colors">{{ $item->waktu_naik?->format('d M Y, H:i') }}</td>
                                    <td class="text-xs text-gray-500 dark:text-gray-400 transition-colors">{{ $item->waktu_turun?->format('d M Y, H:i') }}</td>
                                    <td class="text-xs {{ $item->nominal_denda > 0 ? 'text-red-600 dark:text-red-400 font-semibold' : 'text-gray-500 dark:text-gray-400' }} transition-colors">
                                        {{ $item->nominal_denda > 0 ? 'Rp ' . number_format($item->nominal_denda, 0, ',', '.') : '-' }}
                                    </td>
                                    <td><x-badge :type="$item->status">{{ ucfirst($item->status) }}</x-badge></td>
                                    <td><a href="{{ route('admin.pendakian.show', $item) }}" class="btn-secondary btn-sm">Detail</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>
    @endif
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pendakian.index') }}" class="btn-icon">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Registrasi Pendakian Baru</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Daftarkan pendaki dan logistik bawaan</p>
            </div>
        </div>
    </x-slot>

    <form action="{{ route('admin.pendakian.store') }}" method="POST" enctype="multipart/form-data"
          x-data="registrasiForm()" @submit.prevent="submitForm($event)">
        @csrf

        {{-- Step indicator --}}
        <div class="flex items-center gap-2 mb-6 overflow-x-auto pb-2">
            <template x-for="(step, i) in ['Data Pendakian', 'Data Pendaki', 'Logistik']" :key="i">
                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium whitespace-nowrap transition-colors"
                         :class="currentStep === i ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20' : 'text-gray-500 dark:text-gray-500'">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold"
                              :class="currentStep === i ? 'bg-emerald-500 text-white' : (currentStep > i ? 'bg-emerald-500/20 text-emerald-600 dark:text-emerald-400' : 'bg-gray-200 dark:bg-gray-800 text-gray-500 dark:text-gray-500')"
                              x-text="currentStep > i ? '✓' : (i + 1)"></span>
                        <span x-text="step"></span>
                    </div>
                    <svg x-show="i < 2" class="w-4 h-4 text-gray-300 dark:text-gray-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </template>
        </div>

        {{-- ==================== STEP 1: Data Pendakian ==================== --}}
        <div x-show="currentStep === 0" x-transition>
            {{-- Error banner Step 1 --}}
            <div x-show="formError" x-transition class="mb-4 p-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl">
                <div class="flex items-center gap-2 text-red-600 dark:text-red-400">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="text-sm font-semibold" x-text="formError"></span>
                </div>
            </div>

            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-5 transition-colors">Informasi Pendakian</h3>

                <div class="space-y-5">
                    {{-- Tipe Perjalanan --}}
                    <div>
                        <label class="form-label">Tipe Perjalanan</label>
                        <div class="flex gap-3">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="tipe_perjalanan" value="sendiri" x-model="tipePerjalanan" class="sr-only peer">
                                <div class="px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 text-center text-sm font-medium text-gray-600 dark:text-gray-400 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-500/10 peer-checked:text-emerald-700 dark:peer-checked:text-emerald-400 transition-all hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                    👤 Sendiri
                                </div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="tipe_perjalanan" value="kelompok" x-model="tipePerjalanan" class="sr-only peer">
                                <div class="px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 text-center text-sm font-medium text-gray-600 dark:text-gray-400 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-500/10 peer-checked:text-emerald-700 dark:peer-checked:text-emerald-400 transition-all hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                    👥 Kelompok
                                </div>
                            </label>
                        </div>
                        @error('tipe_perjalanan') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Dynamic Pendakian Fields --}}
                    @foreach($kolomPendakian as $kolom)
                        <div>
                            <label class="form-label">{{ $kolom->label }} @if($kolom->is_required)<span class="text-red-400">*</span>@endif</label>
                            @switch($kolom->tipe)
                                @case('textarea')
                                    <textarea name="pendakian_kolom[{{ $kolom->id }}]" class="form-input" rows="2">{{ old("pendakian_kolom.{$kolom->id}") }}</textarea>
                                    @break
                                @case('select')
                                    <select name="pendakian_kolom[{{ $kolom->id }}]" class="form-select">
                                        <option value="">Pilih...</option>
                                        @foreach($kolom->opsi_json ?? [] as $opsi)
                                            <option value="{{ $opsi }}" {{ old("pendakian_kolom.{$kolom->id}") == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                                        @endforeach
                                    </select>
                                    @break
                                @case('number')
                                    <input type="number" name="pendakian_kolom[{{ $kolom->id }}]"
                                        value="{{ old("pendakian_kolom.{$kolom->id}") }}" class="form-input"
                                        step="1" inputmode="numeric" pattern="[0-9]*">
                                    @break
                                @case('email')
                                    <input type="email" name="pendakian_kolom[{{ $kolom->id }}]"
                                        value="{{ old("pendakian_kolom.{$kolom->id}") }}" class="form-input">
                                    @break
                                @case('date')
                                    <input type="date" name="pendakian_kolom[{{ $kolom->id }}]"
                                        value="{{ old("pendakian_kolom.{$kolom->id}") }}" class="form-input">
                                    @break
                                @default
                                    <input type="text" name="pendakian_kolom[{{ $kolom->id }}]"
                                        value="{{ old("pendakian_kolom.{$kolom->id}") }}" class="form-input">
                            @endswitch
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end mt-6 pt-4 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
                    <button type="button" @click="nextStep(1)" class="btn-primary">
                        Selanjutnya
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </x-card>
        </div>

        {{-- ==================== STEP 2: Data Pendaki ==================== --}}
        <div x-show="currentStep === 1" x-transition>
            {{-- Error banner Step 2 --}}
            <div x-show="formError" x-transition class="mb-4 p-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl">
                <div class="flex items-center gap-2 text-red-600 dark:text-red-400">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="text-sm font-semibold" x-text="formError"></span>
                </div>
            </div>

            <template x-for="(pendaki, pIndex) in pendakiList" :key="pIndex">
                <x-card class="mb-4">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white transition-colors">
                                Pendaki #<span x-text="pIndex + 1"></span>
                            </h3>
                            <span x-show="pIndex === 0" class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-100 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20 transition-colors">Ketua</span>
                        </div>
                        <button type="button" @click="removePendaki(pIndex)" x-show="pendakiList.length > 1"
                                class="btn-icon text-red-500 hover:text-red-600 dark:text-red-400 dark:hover:text-red-300" title="Hapus pendaki">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        {{-- Phone (with auto-complete) --}}
                        <div>
                            <label class="form-label">Nomor Telepon <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <input type="text" :name="'pendaki[' + pIndex + '][nomor_telepon]'"
                                    x-model="pendaki.nomor_telepon"
                                    @input.debounce.500ms="searchPendaki(pIndex)"
                                    :class="'form-input' + (hasError('pendaki_' + pIndex + '_nomor_telepon') ? ' !border-red-500 !ring-red-500/30' : '')"
                                    placeholder="08xxxxxxxxxx">
                                <div x-show="pendaki.searching" class="absolute right-3 top-1/2 -translate-y-1/2">
                                    <svg class="w-4 h-4 text-emerald-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                <div x-show="pendaki.autoFilled" class="absolute right-3 top-1/2 -translate-y-1/2">
                                    <span class="text-emerald-400 text-xs">✓ Auto-fill</span>
                                </div>
                            </div>
                            <p x-show="hasError('pendaki_' + pIndex + '_nomor_telepon')" class="text-red-400 text-xs mt-1">Nomor telepon wajib diisi</p>
                        </div>

                        {{-- Name --}}
                        <div>
                            <label class="form-label">Nama Lengkap <span class="text-red-400">*</span></label>
                            <input type="text" :name="'pendaki[' + pIndex + '][nama_lengkap]'"
                                x-model="pendaki.nama_lengkap"
                                :class="'form-input' + (hasError('pendaki_' + pIndex + '_nama_lengkap') ? ' !border-red-500 !ring-red-500/30' : '')"
                                placeholder="Nama lengkap sesuai KTP">
                            <p x-show="hasError('pendaki_' + pIndex + '_nama_lengkap')" class="text-red-400 text-xs mt-1">Nama lengkap wajib diisi</p>
                        </div>

                        {{-- Dynamic Pendaki Fields --}}
                        @foreach($kolomPendaki as $kolom)
                            <div>
                                <label class="form-label">{{ $kolom->label }} @if($kolom->is_required)<span class="text-red-400">*</span>@endif</label>
                                @switch($kolom->tipe)
                                    @case('textarea')
                                        <textarea :name="'pendaki[' + pIndex + '][kolom][{{ $kolom->id }}]'"
                                            x-model="pendaki.kolom['{{ $kolom->id }}']"
                                            :class="'form-input' + (hasError('pendaki_' + pIndex + '_kolom_{{ $kolom->id }}') ? ' !border-red-500 !ring-red-500/30' : '')"
                                            rows="2"></textarea>
                                        @break
                                    @case('select')
                                        <select :name="'pendaki[' + pIndex + '][kolom][{{ $kolom->id }}]'"
                                            x-model="pendaki.kolom['{{ $kolom->id }}']"
                                            :class="'form-select' + (hasError('pendaki_' + pIndex + '_kolom_{{ $kolom->id }}') ? ' !border-red-500 !ring-red-500/30' : '')">
                                            <option value="">Pilih...</option>
                                            @foreach($kolom->opsi_json ?? [] as $opsi)
                                                <option value="{{ $opsi }}">{{ $opsi }}</option>
                                            @endforeach
                                        </select>
                                        @break
                                    @case('radio')
                                        <div class="flex flex-wrap gap-3">
                                            @foreach($kolom->opsi_json ?? [] as $opsi)
                                                <label class="flex items-center gap-2 cursor-pointer">
                                                    <input type="radio" :name="'pendaki[' + pIndex + '][kolom][{{ $kolom->id }}]'"
                                                        value="{{ $opsi }}" x-model="pendaki.kolom['{{ $kolom->id }}']"
                                                        class="w-4 h-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-emerald-500 focus:ring-emerald-500/50 transition-colors">
                                                    <span class="text-sm text-gray-700 dark:text-gray-300 transition-colors">{{ $opsi }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @break
                                    @case('number')
                                        <input type="number" :name="'pendaki[' + pIndex + '][kolom][{{ $kolom->id }}]'"
                                            x-model="pendaki.kolom['{{ $kolom->id }}']"
                                            :class="'form-input' + (hasError('pendaki_' + pIndex + '_kolom_{{ $kolom->id }}') ? ' !border-red-500 !ring-red-500/30' : '')"
                                            step="1" inputmode="numeric" pattern="[0-9]*">
                                        @break
                                    @case('email')
                                        <input type="email" :name="'pendaki[' + pIndex + '][kolom][{{ $kolom->id }}]'"
                                            x-model="pendaki.kolom['{{ $kolom->id }}']"
                                            :class="'form-input' + (hasError('pendaki_' + pIndex + '_kolom_{{ $kolom->id }}') ? ' !border-red-500 !ring-red-500/30' : '')">
                                        @break
                                    @case('date')
                                        <input type="date" :name="'pendaki[' + pIndex + '][kolom][{{ $kolom->id }}]'"
                                            x-model="pendaki.kolom['{{ $kolom->id }}']"
                                            :class="'form-input' + (hasError('pendaki_' + pIndex + '_kolom_{{ $kolom->id }}') ? ' !border-red-500 !ring-red-500/30' : '')">
                                        @break
                                    @default
                                        <input type="text" :name="'pendaki[' + pIndex + '][kolom][{{ $kolom->id }}]'"
                                            x-model="pendaki.kolom['{{ $kolom->id }}']"
                                            :class="'form-input' + (hasError('pendaki_' + pIndex + '_kolom_{{ $kolom->id }}') ? ' !border-red-500 !ring-red-500/30' : '')">
                                @endswitch
                                <p x-show="hasError('pendaki_' + pIndex + '_kolom_{{ $kolom->id }}')" class="text-red-400 text-xs mt-1">{{ $kolom->label }} wajib diisi</p>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            </template>

            {{-- Add Pendaki Button --}}
            <div x-show="tipePerjalanan === 'kelompok'" class="mb-4">
                <button type="button" @click="addPendaki()"
                    class="w-full py-3 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-2xl text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:border-emerald-300 dark:hover:border-emerald-500/30 transition-all">
                    <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Pendaki
                </button>
            </div>

            <div class="flex justify-between">
                <button type="button" @click="currentStep = 0; formError = ''; errors = {}" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Sebelumnya
                </button>
                <button type="button" @click="nextStep(2)" class="btn-primary">
                    Selanjutnya
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        {{-- ==================== STEP 3: Logistik ==================== --}}
        <div x-show="currentStep === 2" x-transition>
            <x-card class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-5 transition-colors">Barang Bawaan (Master)</h3>

                <div class="space-y-3">
                    @foreach($masterBarang as $index => $barang)
                        <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gray-50 dark:bg-gray-800/30 hover:bg-gray-100 dark:hover:bg-gray-800/50 transition-colors">
                            <div class="flex-1 min-w-0">
                                <span class="text-sm text-gray-800 dark:text-gray-200 transition-colors">{{ $barang->nama_barang }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-500 ml-1 transition-colors">({{ $barang->satuan }})</span>
                            </div>
                            <input type="hidden" name="logistik[{{ $index }}][master_barang_id]" value="{{ $barang->id }}">
                            <input type="number" name="logistik[{{ $index }}][jumlah_bawa]" value="0" min="0"
                                class="w-20 px-3 py-1.5 text-center bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-gray-100 text-sm focus:ring-emerald-500/30 focus:border-emerald-500 transition-colors">
                        </div>
                    @endforeach
                </div>
            </x-card>

            {{-- Custom Items --}}
            <x-card class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-5 transition-colors">Barang Tambahan (Custom)</h3>

                <template x-for="(item, cIndex) in customLogistik" :key="cIndex">
                    <div class="flex items-center gap-3 mb-3">
                        <input type="text" :name="'custom_logistik[' + cIndex + '][nama_barang]'"
                            x-model="item.nama_barang" class="form-input flex-1" placeholder="Nama barang...">
                        <input type="number" :name="'custom_logistik[' + cIndex + '][jumlah_bawa]'"
                            x-model="item.jumlah_bawa" min="1"
                            class="w-20 px-3 py-2.5 text-center bg-white dark:bg-gray-800/50 border border-gray-300 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 text-sm focus:ring-emerald-500/30 focus:border-emerald-500 transition-colors">
                        <button type="button" @click="removeCustom(cIndex)" class="btn-icon text-red-500 dark:text-red-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>

                <button type="button" @click="addCustom()"
                    class="w-full py-2.5 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:border-emerald-300 dark:hover:border-emerald-500/30 transition-all">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Barang Custom
                </button>
            </x-card>

            <div class="flex justify-between">
                <button type="button" @click="currentStep = 1" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Sebelumnya
                </button>
                <button type="submit" class="btn-primary" :disabled="submitting">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span x-text="submitting ? 'Menyimpan...' : 'Daftarkan Pendakian'"></span>
                </button>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        function registrasiForm() {
            return {
                currentStep: 0,
                tipePerjalanan: 'sendiri',
                submitting: false,
                pendakiList: [],
                customLogistik: [],
                errors: {},
                formError: '',
                requiredKolom: @js($kolomPendaki->where('is_required', true)->pluck('id')->values()->toArray()),

                init() {
                    this.pendakiList.push(this.createPendaki());
                },

                createPendaki() {
                    return {
                        nama_lengkap: '',
                        nomor_telepon: '',
                        kolom: {},
                        searching: false,
                        autoFilled: false,
                    };
                },

                addPendaki() {
                    this.pendakiList.push(this.createPendaki());
                },

                removePendaki(index) {
                    if (this.pendakiList.length > 1) {
                        this.pendakiList.splice(index, 1);
                    }
                },

                addCustom() {
                    this.customLogistik.push({ nama_barang: '', jumlah_bawa: 1 });
                },

                removeCustom(index) {
                    this.customLogistik.splice(index, 1);
                },

                hasError(field) {
                    return !!this.errors[field];
                },

                validateStep1() {
                    this.errors = {};
                    this.formError = '';
                    return true;
                },

                validateStep2() {
                    this.errors = {};
                    this.formError = '';

                    let errorCount = 0;

                    for (let i = 0; i < this.pendakiList.length; i++) {
                        const p = this.pendakiList[i];
                        const label = 'Pendaki #' + (i + 1);

                        if (!p.nomor_telepon || !p.nomor_telepon.trim()) {
                            this.errors['pendaki_' + i + '_nomor_telepon'] = true;
                            errorCount++;
                        }

                        if (!p.nama_lengkap || !p.nama_lengkap.trim()) {
                            this.errors['pendaki_' + i + '_nama_lengkap'] = true;
                            errorCount++;
                        }

                        for (const kolomId of this.requiredKolom) {
                            const val = p.kolom[kolomId];
                            if (!val || (typeof val === 'string' && !val.trim()) || (Array.isArray(val) && val.length === 0)) {
                                this.errors['pendaki_' + i + '_kolom_' + kolomId] = true;
                                errorCount++;
                            }
                        }
                    }

                    if (errorCount > 0) {
                        this.formError = 'Mohon lengkapi semua field yang wajib diisi pada data pendaki.';
                        return false;
                    }

                    return true;
                },

                nextStep(target) {
                    this.formError = '';
                    this.errors = {};

                    if (target === 1) {
                        if (!this.validateStep1()) return;
                    } else if (target === 2) {
                        if (!this.validateStep2()) return;
                    }

                    this.currentStep = target;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                async searchPendaki(index) {
                    const phone = this.pendakiList[index].nomor_telepon;
                    if (phone.length < 10) {
                        this.pendakiList[index].autoFilled = false;
                        return;
                    }

                    this.pendakiList[index].searching = true;

                    try {
                        const response = await fetch(`/api/pendaki/search?nomor_telepon=${encodeURIComponent(phone)}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            credentials: 'same-origin',
                        });

                        const data = await response.json();

                        if (data.found) {
                            this.pendakiList[index].nama_lengkap = data.data.nama_lengkap;
                            this.pendakiList[index].autoFilled = true;

                            if (data.data.dynamic_fields) {
                                const kolomMap = @js($kolomPendaki->pluck('id', 'nama_kolom'));
                                for (const [namaKolom, value] of Object.entries(data.data.dynamic_fields)) {
                                    if (kolomMap[namaKolom]) {
                                        this.pendakiList[index].kolom[kolomMap[namaKolom]] = value;
                                    }
                                }
                            }
                        } else {
                            this.pendakiList[index].autoFilled = false;
                        }
                    } catch (e) {
                        console.error('Search error:', e);
                    } finally {
                        this.pendakiList[index].searching = false;
                    }
                },

                submitForm(event) {
                    this.formError = '';
                    this.errors = {};

                    if (!this.validateStep2()) {
                        this.currentStep = 1;
                        return;
                    }

                    this.submitting = true;
                    event.target.submit();
                },
            };
        }
    </script>
    @endpush
</x-app-layout>

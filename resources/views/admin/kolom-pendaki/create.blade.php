<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.kolom-pendaki.index') }}" class="btn-icon">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Tambah Kolom Pendaki</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Buat field form dinamis baru</p>
            </div>
        </div>
    </x-slot>

    <x-card class="max-w-2xl">
        {{-- Validation Error Alert --}}
        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-red-800 dark:text-red-400 mb-2">Terdapat {{ $errors->count() }} kesalahan:</h3>
                        <ul class="list-disc list-inside space-y-1 text-sm text-red-700 dark:text-red-400">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.kolom-pendaki.store') }}" method="POST" x-data="{
            tipe: '{{ old('tipe', 'text') }}',
            opsi: {{ json_encode(old('opsi_json', [''])) }},
            needsOptions() { return ['select', 'radio', 'checkbox'].includes(this.tipe); },
            addOpsi() { this.opsi.push(''); },
            removeOpsi(index) { this.opsi.splice(index, 1); }
        }">
            @csrf

            <div class="space-y-5">
                {{-- Target --}}
                <div>
                    <label class="form-label">Target Form</label>
                    <select name="target" class="form-select @error('target') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                        <option value="pendaki" {{ old('target') === 'pendaki' ? 'selected' : '' }}>Pendaki (per orang)</option>
                        <option value="pendakian" {{ old('target') === 'pendakian' ? 'selected' : '' }}>Pendakian (per rombongan)</option>
                    </select>
                    @error('target') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Label --}}
                <div>
                    <label class="form-label">Label</label>
                    <input type="text" name="label" value="{{ old('label') }}" class="form-input @error('label') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="Contoh: NIK (KTP)">
                    @error('label') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Nama Kolom --}}
                <div>
                    <label class="form-label">Nama Kolom (slug)</label>
                    <input type="text" name="nama_kolom" value="{{ old('nama_kolom') }}" class="form-input @error('nama_kolom') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="Contoh: nik">
                    <p class="text-xs text-gray-500 mt-1">Gunakan huruf kecil tanpa spasi, unik. Contoh: nik, alamat, jenis_kelamin</p>
                    @error('nama_kolom') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Tipe --}}
                <div>
                    <label class="form-label">Tipe Input</label>
                    <select name="tipe" x-model="tipe" class="form-select @error('tipe') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                        @foreach(['text', 'number', 'email', 'date', 'textarea', 'select', 'radio', 'checkbox', 'file'] as $t)
                            <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                    @error('tipe') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Opsi (conditional) --}}
                <div x-show="needsOptions()" x-transition>
                    <label class="form-label">Opsi Pilihan</label>
                    <div class="space-y-2">
                        <template x-for="(item, index) in opsi" :key="index">
                            <div class="flex gap-2">
                                <input type="text" :name="'opsi_json[' + index + ']'" x-model="opsi[index]" class="form-input flex-1" placeholder="Ketik opsi...">
                                <button type="button" @click="removeOpsi(index)" class="btn-icon text-red-400 hover:text-red-300" x-show="opsi.length > 1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                    <button type="button" @click="addOpsi()" class="mt-2 text-sm text-emerald-400 hover:text-emerald-300 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Opsi
                    </button>
                </div>

                {{-- Is Required --}}
                <div>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="hidden" name="is_required" value="0">
                        <input type="checkbox" name="is_required" value="1" {{ old('is_required', true) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-emerald-500 focus:ring-emerald-500/50 transition-colors">
                        <span class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">Wajib diisi</span>
                    </label>
                </div>

                {{-- Urutan --}}
                <div>
                    <label class="form-label">Urutan</label>
                    <input type="number" name="urutan" value="{{ old('urutan', 0) }}" min="0" class="form-input w-24 @error('urutan') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                    @error('urutan') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 pt-4 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan
                    </button>
                    <a href="{{ route('admin.kolom-pendaki.index') }}" class="btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </x-card>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.master-barang.index') }}" class="btn-icon">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Tambah Barang Bawaan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Tambah item logistik baru ke master data</p>
            </div>
        </div>
    </x-slot>

    <x-card class="max-w-xl">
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

        <form action="{{ route('admin.master-barang.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="form-label">Nama Barang <span class="text-red-400">*</span></label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" class="form-input @error('nama_barang') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="Contoh: Tenda">
                    @error('nama_barang') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Satuan <span class="text-red-400">*</span></label>
                    <input type="text" name="satuan" value="{{ old('satuan', 'pcs') }}" class="form-input @error('satuan') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="Contoh: unit, buah, lembar">
                    @error('satuan') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Urutan</label>
                    <input type="number" name="urutan" value="{{ old('urutan', 0) }}" min="0" class="form-input w-24 @error('urutan') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                    @error('urutan') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-3 pt-4 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan
                    </button>
                    <a href="{{ route('admin.master-barang.index') }}" class="btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </x-card>
</x-app-layout>

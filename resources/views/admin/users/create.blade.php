<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="btn-icon" title="Kembali">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Tambah User Baru</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Buat akun pengguna baru untuk sistem</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <x-card>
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

            <form method="POST" action="{{ route('admin.users.store') }}" id="form-create-user">
                @csrf

                <div class="space-y-5">
                    {{-- Nama --}}
                    <div>
                        <label for="input-name" class="form-label">Nama Lengkap <span class="text-red-400">*</span></label>
                        <input type="text" name="name" id="input-name" value="{{ old('name') }}" class="form-input @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="Masukkan nama lengkap">
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="input-email" class="form-label">Email <span class="text-red-400">*</span></label>
                        <input type="email" name="email" id="input-email" value="{{ old('email') }}" class="form-input @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="contoh@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    {{-- Role --}}
                    <div>
                        <label for="select-role" class="form-label">Role <span class="text-red-400">*</span></label>
                        <select name="role" id="select-role" class="form-select @error('role') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="penjaga" {{ old('role') === 'penjaga' ? 'selected' : '' }}>Penjaga</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-1" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="input-password" class="form-label">Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password" id="input-password" class="form-input @error('password') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" placeholder="Minimal 8 karakter">
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="input-password-confirmation" class="form-label">Konfirmasi Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password_confirmation" id="input-password-confirmation" class="form-input" placeholder="Ulangi password">
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 mt-8 pt-5 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary" id="btn-cancel-create">Batal</a>
                    <button type="submit" class="btn-primary" id="btn-submit-create-user">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Simpan User
                    </button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>

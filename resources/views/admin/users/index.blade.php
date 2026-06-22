<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Manajemen User</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Kelola semua akun pengguna sistem</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn-primary" id="btn-tambah-user">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah User
            </a>
        </div>
    </x-slot>

    {{-- Search & Filter --}}
    <div class="mb-6">
        <x-card>
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="form-input" id="input-search-user">
                </div>
                <div class="sm:w-48">
                    <select name="role" class="form-select" id="select-filter-role">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="penjaga" {{ request('role') === 'penjaga' ? 'selected' : '' }}>Penjaga</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn-primary btn-sm" id="btn-filter-user">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Cari
                    </button>
                    @if(request('search') || request('role'))
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary btn-sm" id="btn-reset-filter">Reset</a>
                    @endif
                </div>
            </form>
        </x-card>
    </div>

    {{-- Users Table --}}
    <x-card :padding="false">
        @if($users->isEmpty())
            <div class="text-center py-12 px-6">
                <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <p class="text-gray-500 mb-4">Belum ada user terdaftar</p>
                <a href="{{ route('admin.users.create') }}" class="btn-primary btn-sm">Tambah User Pertama</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="data-table" id="table-users">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="text-gray-500 dark:text-gray-500">{{ $users->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0
                                            {{ $user->role === 'admin' ? 'bg-violet-100 text-violet-700 border border-violet-200 dark:bg-violet-500/10 dark:text-violet-400 dark:border-violet-500/20' : 'bg-amber-100 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20' }}">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <span class="font-medium text-gray-900 dark:text-white transition-colors">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-gray-600 dark:text-gray-400 transition-colors">{{ $user->email }}</td>
                                <td>
                                    <x-badge :type="$user->role">{{ ucfirst($user->role) }}</x-badge>
                                </td>
                                <td class="text-gray-500 dark:text-gray-500 text-xs transition-colors">{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="flex items-center justify-end gap-1" x-data>
                                        {{-- Edit --}}
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-icon" title="Edit User" id="btn-edit-user-{{ $user->id }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        {{-- Reset Password --}}
                                        <button @click="$dispatch('open-modal', 'reset-password-{{ $user->id }}')" class="btn-icon text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300" title="Reset Password" id="btn-reset-pw-{{ $user->id }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                        </button>

                                        {{-- Delete --}}
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-icon text-red-500 hover:text-red-600 dark:text-red-400 dark:hover:text-red-300" title="Hapus User" id="btn-delete-user-{{ $user->id }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            {{-- Reset Password Modal --}}
                            <x-modal name="reset-password-{{ $user->id }}" title="Reset Password — {{ $user->name }}">
                                <form action="{{ route('admin.users.resetPassword', $user) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="space-y-4">
                                        <div>
                                            <label class="form-label">Password Baru</label>
                                            <input type="password" name="password" class="form-input" required id="input-new-password-{{ $user->id }}">
                                        </div>
                                        <div>
                                            <label class="form-label">Konfirmasi Password</label>
                                            <input type="password" name="password_confirmation" class="form-input" required id="input-confirm-password-{{ $user->id }}">
                                        </div>
                                    </div>
                                    <x-slot name="footer">
                                        <button type="button" @click="show = false" class="btn-secondary btn-sm">Batal</button>
                                        <button type="submit" class="btn-warning btn-sm" id="btn-submit-reset-pw-{{ $user->id }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                            Reset Password
                                        </button>
                                    </x-slot>
                                </form>
                            </x-modal>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-5 sm:px-6 py-4 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
                {{ $users->links() }}
            </div>
        @endif
    </x-card>
</x-app-layout>

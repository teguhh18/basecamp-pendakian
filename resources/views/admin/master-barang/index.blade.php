<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Master Barang Bawaan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Kelola daftar barang logistik pendakian</p>
            </div>
            <a href="{{ route('admin.master-barang.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Barang
            </a>
        </div>
    </x-slot>

    <x-card :padding="false">
        @if($barang->isEmpty())
            <div class="text-center py-12 px-6">
                <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <p class="text-gray-500 mb-4">Belum ada data barang bawaan</p>
                <a href="{{ route('admin.master-barang.create') }}" class="btn-primary btn-sm">Tambah Barang Pertama</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barang as $item)
                            <tr>
                                <td class="text-gray-500">{{ $item->urutan }}</td>
                                <td class="font-medium text-gray-900 dark:text-white transition-colors">{{ $item->nama_barang }}</td>
                                <td class="text-gray-600 dark:text-gray-400 transition-colors">{{ $item->satuan }}</td>
                                <td>
                                    <form action="{{ route('admin.master-barang.toggle', $item) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $item->is_active ? 'bg-emerald-600' : 'bg-gray-300 dark:bg-gray-700' }}">
                                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform {{ $item->is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.master-barang.edit', $item) }}" class="btn-icon" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.master-barang.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus barang ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-icon text-red-500 hover:text-red-600 dark:text-red-400 dark:hover:text-red-300">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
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
</x-app-layout>

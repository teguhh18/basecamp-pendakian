<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterBarangBawaan;
use Illuminate\Http\Request;

class MasterBarangBawaanController extends Controller
{
    public function index()
    {
        $barang = MasterBarangBawaan::ordered()->get();
        return view('admin.master-barang.index', compact('barang'));
    }

    public function create()
    {
        return view('admin.master-barang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255|unique:master_barang_bawaan,nama_barang',
            'satuan' => 'required|string|max:50',
            'urutan' => 'integer|min:0',
        ]);

        $validated['is_active'] = true;

        MasterBarangBawaan::create($validated);

        return redirect()->route('admin.master-barang.index')
            ->with('success', 'Barang bawaan berhasil ditambahkan.');
    }

    public function edit(MasterBarangBawaan $master_barang)
    {
        return view('admin.master-barang.edit', ['barang' => $master_barang]);
    }

    public function update(Request $request, MasterBarangBawaan $master_barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255|unique:master_barang_bawaan,nama_barang,' . $master_barang->id,
            'satuan' => 'required|string|max:50',
            'urutan' => 'integer|min:0',
        ]);

        $master_barang->update($validated);

        return redirect()->route('admin.master-barang.index')
            ->with('success', 'Barang bawaan berhasil diperbarui.');
    }

    public function destroy(MasterBarangBawaan $master_barang)
    {
        $master_barang->delete();

        return redirect()->route('admin.master-barang.index')
            ->with('success', 'Barang bawaan berhasil dihapus.');
    }

    public function toggleActive(MasterBarangBawaan $master_barang)
    {
        $master_barang->update(['is_active' => !$master_barang->is_active]);

        return back()->with('success', 'Status barang berhasil diubah.');
    }
}

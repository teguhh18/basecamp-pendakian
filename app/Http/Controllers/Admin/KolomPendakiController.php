<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KolomPendaki;
use Illuminate\Http\Request;

class KolomPendakiController extends Controller
{
    public function index()
    {
        $kolom = KolomPendaki::ordered()->get();
        return view('admin.kolom-pendaki.index', compact('kolom'));
    }

    public function create()
    {
        return view('admin.kolom-pendaki.create');
    }

    public function store(Request $request)
    {
        // Filter out empty opsi_json values before validation
        $opsiJson = $request->input('opsi_json', []);
        if (is_array($opsiJson)) {
            $opsiJson = array_values(array_filter($opsiJson, fn($val) => $val !== '' && $val !== null));
            $request->merge(['opsi_json' => $opsiJson]);
        }

        $validated = $request->validate([
            'target' => 'required|in:pendakian,pendaki',
            'label' => 'required|string|max:255',
            'nama_kolom' => 'required|string|max:255|unique:kolom_pendaki,nama_kolom',
            'tipe' => 'required|in:text,number,email,date,textarea,select,radio,checkbox,file',
            'is_required' => 'boolean',
            'opsi_json' => 'nullable|array',
            'opsi_json.*' => 'string|max:255',
            'urutan' => 'integer|min:0',
        ]);

        $validated['is_required'] = $request->boolean('is_required');
        $validated['is_active'] = true;

        // Set opsi_json to null if empty array
        if (empty($validated['opsi_json'])) {
            $validated['opsi_json'] = null;
        }

        KolomPendaki::create($validated);

        return redirect()->route('admin.kolom-pendaki.index')
            ->with('success', 'Kolom pendaki berhasil ditambahkan.');
    }

    public function edit(KolomPendaki $kolom_pendaki)
    {
        return view('admin.kolom-pendaki.edit', ['kolom' => $kolom_pendaki]);
    }

    public function update(Request $request, KolomPendaki $kolom_pendaki)
    {
        // Filter out empty opsi_json values before validation
        $opsiJson = $request->input('opsi_json', []);
        if (is_array($opsiJson)) {
            $opsiJson = array_values(array_filter($opsiJson, fn($val) => $val !== '' && $val !== null));
            $request->merge(['opsi_json' => $opsiJson]);
        }

        $validated = $request->validate([
            'target' => 'required|in:pendakian,pendaki',
            'label' => 'required|string|max:255',
            'nama_kolom' => 'required|string|max:255|unique:kolom_pendaki,nama_kolom,' . $kolom_pendaki->id,
            'tipe' => 'required|in:text,number,email,date,textarea,select,radio,checkbox,file',
            'is_required' => 'boolean',
            'opsi_json' => 'nullable|array',
            'opsi_json.*' => 'string|max:255',
            'urutan' => 'integer|min:0',
        ]);

        $validated['is_required'] = $request->boolean('is_required');

        // Set opsi_json to null if empty array
        if (empty($validated['opsi_json'])) {
            $validated['opsi_json'] = null;
        }

        $kolom_pendaki->update($validated);

        return redirect()->route('admin.kolom-pendaki.index')
            ->with('success', 'Kolom pendaki berhasil diperbarui.');
    }

    public function destroy(KolomPendaki $kolom_pendaki)
    {
        $kolom_pendaki->delete();

        return redirect()->route('admin.kolom-pendaki.index')
            ->with('success', 'Kolom pendaki berhasil dihapus.');
    }

    public function toggleActive(KolomPendaki $kolom_pendaki)
    {
        $kolom_pendaki->update(['is_active' => !$kolom_pendaki->is_active]);

        return back()->with('success', 'Status kolom berhasil diubah.');
    }
}

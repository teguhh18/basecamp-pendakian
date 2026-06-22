<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KolomPendaki;
use App\Models\MasterBarangBawaan;
use App\Models\Pendakian;
use App\Models\Pendaki;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    protected array $models = [
        'pendakian' => Pendakian::class,
        'pendaki' => Pendaki::class,
        'kolom_pendaki' => KolomPendaki::class,
        'master_barang_bawaan' => MasterBarangBawaan::class,
    ];

    protected array $labels = [
        'pendakian' => 'Pendakian',
        'pendaki' => 'Pendaki',
        'kolom_pendaki' => 'Kolom Pendaki',
        'master_barang_bawaan' => 'Barang Bawaan',
    ];

    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'pendakian');
        $trashedData = [];

        foreach ($this->models as $key => $modelClass) {
            $trashedData[$key] = [
                'label' => $this->labels[$key],
                'items' => $modelClass::onlyTrashed()->latest('deleted_at')->get(),
                'count' => $modelClass::onlyTrashed()->count(),
            ];
        }

        return view('admin.trash.index', compact('trashedData', 'activeTab'));
    }

    public function restore(string $model, int $id)
    {
        if (!isset($this->models[$model])) {
            abort(404, 'Model tidak ditemukan.');
        }

        $record = $this->models[$model]::onlyTrashed()->findOrFail($id);
        $record->restore();

        return back()->with('success', "{$this->labels[$model]} berhasil dipulihkan.");
    }

    public function forceDelete(string $model, int $id)
    {
        if (!isset($this->models[$model])) {
            abort(404, 'Model tidak ditemukan.');
        }

        $record = $this->models[$model]::onlyTrashed()->findOrFail($id);
        $record->forceDelete();

        return back()->with('success', "{$this->labels[$model]} berhasil dihapus permanen.");
    }
}

<?php

namespace App\Http\Controllers\Penjaga;

use App\Actions\CheckoutPendakianAction;
use App\Actions\CreatePendakianAction;
use App\Http\Controllers\Controller;
use App\Models\KolomPendaki;
use App\Models\MasterBarangBawaan;
use App\Models\Pendakian;
use Illuminate\Http\Request;

class PendakianController extends Controller
{
    public function create()
    {
        // Single query to get all kolom, then filter in PHP
        $allKolom = KolomPendaki::active()->ordered()->get();
        $kolomPendaki = $allKolom->where('target', 'pendaki')->values();
        $kolomPendakian = $allKolom->where('target', 'pendakian')->values();
        $masterBarang = MasterBarangBawaan::active()->ordered()->get();

        return view('penjaga.pendakian.create', compact('kolomPendaki', 'kolomPendakian', 'masterBarang'));
    }

    public function store(Request $request, CreatePendakianAction $action)
    {
        // Base validation rules
        $rules = [
            'tipe_perjalanan' => 'required|in:sendiri,kelompok',
            'pendaki' => 'required|array|min:1',
            'pendaki.*.nama_lengkap' => 'required|string|max:255',
            'pendaki.*.nomor_telepon' => 'required|string|max:20',
            'logistik' => 'nullable|array',
            'logistik.*.master_barang_id' => 'nullable|exists:master_barang_bawaan,id',
            'logistik.*.jumlah_bawa' => 'required_with:logistik.*.master_barang_id|integer|min:0',
            'custom_logistik' => 'nullable|array',
            'custom_logistik.*.nama_barang' => 'required_with:custom_logistik|string|max:255',
            'custom_logistik.*.jumlah_bawa' => 'required_with:custom_logistik|integer|min:1',
        ];

        // Add dynamic validation rules for kolom_pendaki fields
        $kolomPendaki = KolomPendaki::active()->forTarget('pendaki')->get();
        foreach ($kolomPendaki as $kolom) {
            $baseRule = $kolom->is_required ? 'required' : 'nullable';

            switch ($kolom->tipe) {
                case 'number':
                    $rules["pendaki.*.kolom.{$kolom->id}"] = "{$baseRule}|numeric";
                    break;
                case 'email':
                    $rules["pendaki.*.kolom.{$kolom->id}"] = "{$baseRule}|email";
                    break;
                case 'date':
                    $rules["pendaki.*.kolom.{$kolom->id}"] = "{$baseRule}|date";
                    break;
                case 'text':
                case 'textarea':
                    $rules["pendaki.*.kolom.{$kolom->id}"] = "{$baseRule}|string|max:1000";
                    break;
                case 'select':
                case 'radio':
                    $rules["pendaki.*.kolom.{$kolom->id}"] = "{$baseRule}|string|max:255";
                    break;
                case 'checkbox':
                    $rules["pendaki.*.kolom.{$kolom->id}"] = "{$baseRule}|array";
                    break;
            }
        }

        $request->validate($rules);

        $pendakian = $action->execute($request->all());

        return redirect()->route('penjaga.pendakian.show', $pendakian)
            ->with('success', "Pendakian {$pendakian->kode_pendakian} berhasil didaftarkan!");
    }

    public function show(Pendakian $pendakian)
    {
        $pendakian->load(['pendaki.nilaiKolom.kolomPendaki', 'logistik.masterBarang', 'petugas']);

        return view('penjaga.pendakian.show', compact('pendakian'));
    }

    public function checkout(Request $request, Pendakian $pendakian, CheckoutPendakianAction $action)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'logistik' => 'required|array',
            'logistik.*.id' => 'required|exists:logistik_pendakian,id',
            'logistik.*.jumlah_turun' => 'required|integer|min:0',
            'nominal_denda' => 'nullable|numeric|min:0',
            'keterangan_denda' => 'nullable|string|max:1000',
            'foto_bukti_denda' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            \Illuminate\Support\Facades\Log::error('Validation failed: ' . json_encode($validator->errors()->all()));
            \Illuminate\Support\Facades\Log::info('Payload: ' . json_encode($request->all()));
            return back()->withErrors($validator)->withInput();
        }

        $action->execute($pendakian, $request->all(), $request->file('foto_bukti_denda'));

        return redirect()->route('penjaga.dashboard')
            ->with('success', "Pendakian {$pendakian->kode_pendakian} berhasil diproses turun!");
    }
}

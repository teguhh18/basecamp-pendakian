<?php

namespace App\Http\Controllers\Admin;

use App\Actions\CheckoutPendakianAction;
use App\Actions\CreatePendakianAction;
use App\Http\Controllers\Controller;
use App\Models\KolomPendaki;
use App\Models\LogistikPendakian;
use App\Models\MasterBarangBawaan;
use App\Models\Pendaki;
use App\Models\Pendakian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PendakianController extends Controller
{
    /**
     * Tampilkan daftar pendaki aktif (naik) dan riwayat turun.
     */
    public function index(Request $request)
    {
        $activeTab = $request->input('tab', 'aktif');

        // Stats queries - optimized with Laravel query builder
        $aktif = Pendakian::naik()->count();
        $riwayat = Pendakian::turun()->count();

        $today = today()->toDateString();
        $selesaiHariIni = Pendakian::turun()
            ->whereDate('waktu_turun', $today)
            ->count();

        $totalDendaHariIni = Pendakian::where('status', 'turun')
            ->where('nominal_denda', '>', 0)
            ->whereDate('waktu_turun', $today)
            ->sum('nominal_denda');

        $totalPendakiAktif = Pendaki::whereHas('pendakian', fn($q) => $q->where('status', 'naik'))
            ->count();

        $stats = [
            'aktif' => $aktif,
            'riwayat' => $riwayat,
            'total_pendaki_aktif' => $totalPendakiAktif,
            'selesai_hari_ini' => $selesaiHariIni,
            'total_denda_hari_ini' => $totalDendaHariIni,
        ];

        // Load data berdasarkan tab yang aktif
        $pendakianAktif = collect();
        $pendakianSelesai = collect();

        if ($activeTab === 'riwayat') {
            $pendakianSelesai = Pendakian::turun()
                ->with(['pendaki:id,pendakian_id,nama_lengkap,is_ketua', 'petugas:id,name'])
                ->withCount('pendaki')
                ->latest('waktu_turun')
                ->take(20)
                ->get();
        } else {
            $pendakianAktif = Pendakian::naik()
                ->with(['pendaki:id,pendakian_id,nama_lengkap,is_ketua,nomor_telepon', 'petugas:id,name', 'logistik.masterBarang:id,nama_barang,satuan'])
                ->withCount('pendaki')
                ->latest('waktu_naik')
                ->get();
        }

        return view('admin.pendakian.index', compact('pendakianAktif', 'pendakianSelesai', 'stats', 'activeTab'));
    }

    /**
     * Form registrasi pendakian baru.
     */
    public function create()
    {
        $kolomPendaki = KolomPendaki::active()->forTarget('pendaki')->ordered()->get();
        $kolomPendakian = KolomPendaki::active()->forTarget('pendakian')->ordered()->get();
        $masterBarang = MasterBarangBawaan::active()->ordered()->get();

        return view('admin.pendakian.create', compact('kolomPendaki', 'kolomPendakian', 'masterBarang'));
    }

    /**
     * Simpan data pendakian baru.
     */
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

        return redirect()->route('admin.pendakian.show', $pendakian)
            ->with('success', "Pendakian {$pendakian->kode_pendakian} berhasil didaftarkan!");
    }

    /**
     * Detail pendakian.
     */
    public function show(Pendakian $pendakian)
    {
        $pendakian->load(['pendaki.nilaiKolom.kolomPendaki', 'logistik.masterBarang', 'petugas']);

        return view('admin.pendakian.show', compact('pendakian'));
    }

    /**
     * Proses checkout / pendaki turun.
     */
    public function checkout(Request $request, Pendakian $pendakian, CheckoutPendakianAction $action)
    {
        $validator = Validator::make($request->all(), [
            'logistik' => 'required|array',
            'logistik.*.id' => 'required|exists:logistik_pendakian,id',
            'logistik.*.jumlah_turun' => 'required|integer|min:0',
            'nominal_denda' => 'nullable|numeric|min:0',
            'keterangan_denda' => 'nullable|string|max:1000',
            'foto_bukti_denda' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed: ' . json_encode($validator->errors()->all()));
            Log::info('Payload: ' . json_encode($request->all()));
            return back()->withErrors($validator)->withInput();
        }

        $action->execute($pendakian, $request->all(), $request->file('foto_bukti_denda'));

        return redirect()->route('admin.pendakian.index')
            ->with('success', "Pendakian {$pendakian->kode_pendakian} berhasil diproses turun!");
    }
}

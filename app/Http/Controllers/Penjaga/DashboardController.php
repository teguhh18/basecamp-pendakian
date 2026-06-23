<?php

namespace App\Http\Controllers\Penjaga;

use App\Http\Controllers\Controller;
use App\Models\Pendakian;

class DashboardController extends Controller
{
    public function index()
    {
        $pendakianAktif = Pendakian::naik()
            ->with(['pendaki:id,pendakian_id,nama_lengkap,is_ketua,nomor_telepon', 'petugas:id,name', 'logistik.masterBarang:id,nama_barang,satuan'])
            ->withCount('pendaki')
            ->latest('waktu_naik')
            ->get();

        $stats = [
            'aktif' => $pendakianAktif->count(),
            'total_pendaki_aktif' => $pendakianAktif->sum('pendaki_count'),
            'selesai_hari_ini' => Pendakian::turun()->whereDate('waktu_turun', today())->count(),
        ];

        return view('penjaga.dashboard', compact('pendakianAktif', 'stats'));
    }
}

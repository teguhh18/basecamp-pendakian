<?php

namespace App\Http\Controllers\Penjaga;

use App\Http\Controllers\Controller;
use App\Models\Pendakian;

class DashboardController extends Controller
{
    public function index()
    {
        $pendakianAktif = Pendakian::naik()
            ->with(['pendaki', 'petugas', 'logistik.masterBarang'])
            ->latest('waktu_naik')
            ->get();

        $stats = [
            'aktif' => $pendakianAktif->count(),
            'total_pendaki_aktif' => $pendakianAktif->sum(fn($p) => $p->pendaki->count()),
            'selesai_hari_ini' => Pendakian::turun()->whereDate('waktu_turun', today())->count(),
        ];

        return view('penjaga.dashboard', compact('pendakianAktif', 'stats'));
    }
}

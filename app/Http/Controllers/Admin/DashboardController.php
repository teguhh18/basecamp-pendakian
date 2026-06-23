<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendakian;
use App\Models\Pendaki;
use App\Models\MasterBarangBawaan;
use App\Models\KolomPendaki;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pendakian_hari_ini' => Pendakian::whereDate('waktu_naik', today())->count(),
            'pendaki_aktif' => Pendaki::whereHas('pendakian', fn($q) => $q->where('status', 'naik'))->count(),
            'total_pendakian' => Pendakian::count(),
            'total_denda' => Pendakian::where('nominal_denda', '>', 0)->sum('nominal_denda'),
            'total_barang' => MasterBarangBawaan::active()->count(),
            'total_kolom' => KolomPendaki::active()->count(),
        ];

        $recentPendakian = Pendakian::with(['petugas:id,name', 'pendaki:id,pendakian_id,nama_lengkap,is_ketua'])
            ->latest('waktu_naik')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPendakian'));
    }
}

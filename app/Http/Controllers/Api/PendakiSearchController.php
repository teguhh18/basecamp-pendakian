<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pendaki;
use Illuminate\Http\Request;

class PendakiSearchController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'nomor_telepon' => 'required|string|min:3',
        ]);

        $pendaki = Pendaki::where('nomor_telepon', $request->nomor_telepon)
            ->with('nilaiKolom.kolomPendaki')
            ->latest()
            ->first();

        if (!$pendaki) {
            return response()->json(['found' => false]);
        }

        // Transform dynamic field values
        $dynamicFields = [];
        foreach ($pendaki->nilaiKolom as $nilai) {
            if ($nilai->kolomPendaki) {
                $dynamicFields[$nilai->kolomPendaki->nama_kolom] = $nilai->nilai_text;
            }
        }

        return response()->json([
            'found' => true,
            'data' => [
                'nama_lengkap' => $pendaki->nama_lengkap,
                'nomor_telepon' => $pendaki->nomor_telepon,
                'dynamic_fields' => $dynamicFields,
            ],
        ]);
    }
}

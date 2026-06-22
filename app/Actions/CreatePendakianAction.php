<?php

namespace App\Actions;

use App\Models\KolomPendaki;
use App\Models\LogistikPendakian;
use App\Models\NilaiKolomPendaki;
use App\Models\Pendaki;
use App\Models\Pendakian;
use Illuminate\Support\Facades\DB;

class CreatePendakianAction
{
    public function execute(array $data): Pendakian
    {
        return DB::transaction(function () use ($data) {
            // 1. Create Pendakian
            $pendakian = Pendakian::create([
                'kode_pendakian' => Pendakian::generateKode(),
                'tipe_perjalanan' => $data['tipe_perjalanan'],
                'status' => 'naik',
                'waktu_naik' => now(),
                'petugas_id' => auth()->id(),
            ]);

            // 2. Create Pendaki records
            foreach ($data['pendaki'] as $index => $pendakiData) {
                $pendaki = Pendaki::create([
                    'pendakian_id' => $pendakian->id,
                    'is_ketua' => $index === 0, // First climber is ketua
                    'nama_lengkap' => $pendakiData['nama_lengkap'],
                    'nomor_telepon' => $pendakiData['nomor_telepon'],
                ]);

                // 3. Create NilaiKolomPendaki (dynamic field values)
                if (isset($pendakiData['kolom'])) {
                    foreach ($pendakiData['kolom'] as $kolomId => $nilai) {
                        // Validate kolom_pendaki_id exists
                        if (!KolomPendaki::where('id', $kolomId)->exists()) {
                            continue;
                        }

                        if (!empty($nilai)) {
                            NilaiKolomPendaki::create([
                                'pendaki_id' => $pendaki->id,
                                'kolom_pendaki_id' => $kolomId,
                                'nilai_text' => is_array($nilai) ? json_encode($nilai) : $nilai,
                            ]);
                        }
                    }
                }
            }

            // 4. Create LogistikPendakian (master items)
            if (!empty($data['logistik'])) {
                foreach ($data['logistik'] as $logistik) {
                    if (!empty($logistik['master_barang_id']) && ($logistik['jumlah_bawa'] ?? 0) > 0) {
                        LogistikPendakian::create([
                            'pendakian_id' => $pendakian->id,
                            'master_barang_id' => $logistik['master_barang_id'],
                            'jumlah_bawa' => $logistik['jumlah_bawa'],
                        ]);
                    }
                }
            }

            // 5. Create LogistikPendakian (custom items)
            if (!empty($data['custom_logistik'])) {
                foreach ($data['custom_logistik'] as $custom) {
                    if (!empty($custom['nama_barang']) && ($custom['jumlah_bawa'] ?? 0) > 0) {
                        LogistikPendakian::create([
                            'pendakian_id' => $pendakian->id,
                            'nama_barang_custom' => $custom['nama_barang'],
                            'jumlah_bawa' => $custom['jumlah_bawa'],
                        ]);
                    }
                }
            }

            return $pendakian;
        });
    }
}

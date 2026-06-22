<?php

namespace App\Actions;

use App\Models\LogistikPendakian;
use App\Models\Pendakian;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CheckoutPendakianAction
{
    public function execute(Pendakian $pendakian, array $data, ?UploadedFile $fotoBukti = null): Pendakian
    {
        return DB::transaction(function () use ($pendakian, $data, $fotoBukti) {
            // 1. Update logistik jumlah_turun
            foreach ($data['logistik'] as $logistikData) {
                LogistikPendakian::where('id', $logistikData['id'])
                    ->where('pendakian_id', $pendakian->id)
                    ->update(['jumlah_turun' => $logistikData['jumlah_turun']]);
            }

            // 2. Handle denda
            $updateData = [
                'status' => 'turun',
                'waktu_turun' => now(),
            ];

            if (!empty($data['nominal_denda']) && $data['nominal_denda'] > 0) {
                $updateData['nominal_denda'] = $data['nominal_denda'];
                $updateData['keterangan_denda'] = $data['keterangan_denda'] ?? null;

                // Upload foto bukti denda
                if ($fotoBukti) {
                    $path = $fotoBukti->store('bukti-denda', 'public');
                    $updateData['foto_bukti_denda'] = $path;
                }
            }

            // 3. Update pendakian status
            $pendakian->update($updateData);

            return $pendakian->fresh();
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogistikPendakian extends Model
{
    protected $table = 'logistik_pendakian';

    protected $fillable = [
        'pendakian_id',
        'master_barang_id',
        'nama_barang_custom',
        'jumlah_bawa',
        'jumlah_turun',
    ];

    // Relationships
    public function pendakian()
    {
        return $this->belongsTo(Pendakian::class);
    }

    public function masterBarang()
    {
        return $this->belongsTo(MasterBarangBawaan::class, 'master_barang_id');
    }

    // Helpers
    public function getNamaBarangAttribute(): string
    {
        return $this->masterBarang?->nama_barang ?? $this->nama_barang_custom ?? '-';
    }

    public function isCustom(): bool
    {
        return is_null($this->master_barang_id);
    }
}

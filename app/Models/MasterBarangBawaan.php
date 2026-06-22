<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class MasterBarangBawaan extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'master_barang_bawaan';

    protected $fillable = [
        'nama_barang',
        'satuan',
        'is_active',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama_barang', 'satuan', 'is_active', 'urutan'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Barang Bawaan '{$this->nama_barang}' telah di-{$eventName}");
    }

    // Relationships
    public function logistikPendakian()
    {
        return $this->hasMany(LogistikPendakian::class, 'master_barang_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')->orderBy('id');
    }
}

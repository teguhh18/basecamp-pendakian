<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Pendaki extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'pendaki';

    protected $fillable = [
        'pendakian_id',
        'is_ketua',
        'nama_lengkap',
        'nomor_telepon',
    ];

    protected function casts(): array
    {
        return [
            'is_ketua' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['pendakian_id', 'is_ketua', 'nama_lengkap', 'nomor_telepon'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Pendaki '{$this->nama_lengkap}' telah di-{$eventName}");
    }

    // Relationships
    public function pendakian()
    {
        return $this->belongsTo(Pendakian::class);
    }

    public function nilaiKolom()
    {
        return $this->hasMany(NilaiKolomPendaki::class);
    }
}

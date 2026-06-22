<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Pendakian extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'pendakian';

    protected $fillable = [
        'kode_pendakian',
        'tipe_perjalanan',
        'status',
        'waktu_naik',
        'waktu_turun',
        'nominal_denda',
        'foto_bukti_denda',
        'keterangan_denda',
        'petugas_id',
    ];

    protected function casts(): array
    {
        return [
            'waktu_naik' => 'datetime',
            'waktu_turun' => 'datetime',
            'nominal_denda' => 'decimal:2',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['kode_pendakian', 'tipe_perjalanan', 'status', 'waktu_naik', 'waktu_turun', 'nominal_denda', 'keterangan_denda'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Pendakian '{$this->kode_pendakian}' telah di-{$eventName}");
    }

    // Relationships
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function pendaki()
    {
        return $this->hasMany(Pendaki::class);
    }

    public function logistik()
    {
        return $this->hasMany(LogistikPendakian::class);
    }

    // Scopes
    public function scopeNaik($query)
    {
        return $query->where('status', 'naik');
    }

    public function scopeTurun($query)
    {
        return $query->where('status', 'turun');
    }

    // Helpers
    public static function generateKode(): string
    {
        $today = now()->format('Ymd');
        $last = static::where('kode_pendakian', 'like', "PDK-{$today}-%")
            ->orderBy('kode_pendakian', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->kode_pendakian, -3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return "PDK-{$today}-{$newNumber}";
    }
}

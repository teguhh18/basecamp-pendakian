<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class KolomPendaki extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'kolom_pendaki';

    protected $fillable = [
        'target',
        'label',
        'nama_kolom',
        'tipe',
        'is_required',
        'opsi_json',
        'urutan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'is_active' => 'boolean',
            'opsi_json' => 'array',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['target', 'label', 'nama_kolom', 'tipe', 'is_required', 'opsi_json', 'urutan', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Kolom Pendaki '{$this->label}' telah di-{$eventName}");
    }

    // Relationships
    public function nilaiKolomPendaki()
    {
        return $this->hasMany(NilaiKolomPendaki::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForTarget($query, string $target)
    {
        return $query->where('target', $target);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')->orderBy('id');
    }
}

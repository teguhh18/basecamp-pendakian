<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiKolomPendaki extends Model
{
    protected $table = 'nilai_kolom_pendaki';

    protected $fillable = [
        'pendaki_id',
        'kolom_pendaki_id',
        'nilai_text',
        'file_path',
    ];

    // Relationships
    public function pendaki()
    {
        return $this->belongsTo(Pendaki::class);
    }

    public function kolomPendaki()
    {
        return $this->belongsTo(KolomPendaki::class);
    }
}

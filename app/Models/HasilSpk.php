<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSpk extends Model
{
    // Tentukan nama tabel secara eksplisit
    protected $table = 'hasil_spk'; // singular, sesuai migration

    protected $fillable = [
        'alternatif_id',
        'probabilitas_positif',
        'probabilitas_negatif',
        'keputusan',
        'confidence',
        'user_id'
    ];

    protected $casts = [
        'probabilitas_positif' => 'float',
        'probabilitas_negatif' => 'float',
        'confidence' => 'float'
    ];

    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
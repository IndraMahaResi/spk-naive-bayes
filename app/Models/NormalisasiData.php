<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NormalisasiData extends Model
{
    protected $table = 'normalisasi_data';
    
    protected $fillable = [
        'alternatif_id',
        'kriteria_id',
        'nilai_asli',
        'nilai_normalisasi'
    ];

    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class);
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
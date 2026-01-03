<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
     protected $table = 'kriterias'; // plural

    protected $fillable = [
        'kode_kriteria', 
        'nama_kriteria', 
        'jenis', 
        'bobot',
        'keterangan',
        'min',
        'max'
    ];

    protected $casts = [
        'bobot' => 'float',
        'min' => 'float',
        'max' => 'float'
    ];

    // ... method lainnya ...
     public function nilaiAlternatifs()
    {
        return $this->hasMany(NilaiAlternatif::class);
    }
}
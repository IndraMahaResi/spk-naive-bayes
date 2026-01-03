<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    protected $fillable = [
        'kode_alternatif', 
        'nama_alternatif', 
        'deskripsi', 
        'user_id',
        'status_training',
        'hasil_aktual'
    ];

    protected $casts = [
        'status_training' => 'string',
        'hasil_aktual' => 'string'
    ];

    // ... method yang sudah ada sebelumnya ...

    public function normalisasiData()
    {
        return $this->hasMany(NormalisasiData::class);
    }

    public function scopeTraining($query)
    {
        return $query->where('status_training', 'training');
    }

    public function scopeTesting($query)
    {
        return $query->where('status_training', 'testing');
    }

    public function scopeByUser($query, $userId = null)
    {
        return $query->where('user_id', $userId ?? auth()->id());
    }
}
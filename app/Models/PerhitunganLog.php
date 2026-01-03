<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerhitunganLog extends Model
{
    protected $table = 'perhitungan_logs';
    
    protected $fillable = [
        'jenis_perhitungan',
        'parameter',
        'waktu_eksekusi',
        'user_id'
    ];
}
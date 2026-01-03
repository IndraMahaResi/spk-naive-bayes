<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NaiveBayesModel extends Model
{
    protected $table = 'naive_bayes_models';
    
    protected $fillable = [
        'probabilitas_positif',
        'probabilitas_negatif',
        'likelihood_positif',
        'likelihood_negatif',
        'akurasi',
        'user_id'
    ];

    protected $casts = [
        'likelihood_positif' => 'array',
        'likelihood_negatif' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
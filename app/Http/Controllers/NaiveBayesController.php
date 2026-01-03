<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NaiveBayesFormController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $alternatifCount = Alternatif::where('user_id', $user->id)->count();
        $alternatifWithResult = Alternatif::where('user_id', $user->id)
            ->whereNotNull('hasil_aktual')
            ->count();
            
        $kriteriaCount = Kriteria::count();
        
        $layakCount = Alternatif::where('user_id', $user->id)
            ->where('hasil_aktual', 'Layak')
            ->count();
            
        $tidakLayakCount = Alternatif::where('user_id', $user->id)
            ->where('hasil_aktual', 'Tidak Layak')
            ->count();

        return view('naive-bayes.form', compact(
            'alternatifCount',
            'alternatifWithResult',
            'kriteriaCount',
            'layakCount',
            'tidakLayakCount'
        ));
    }
}
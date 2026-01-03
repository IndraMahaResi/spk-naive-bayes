<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilSpk;
use App\Models\Kriteria;
use App\Models\NaiveBayesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $totalAlternatif = Alternatif::where('user_id', $user->id)->count();
        $totalKriteria = Kriteria::count();
        $totalModels = NaiveBayesModel::where('user_id', $user->id)->count();
        
        $akurasiTertinggi = NaiveBayesModel::where('user_id', $user->id)->max('akurasi');
        
        $hasilTerbaru = HasilSpk::where('user_id', $user->id)
            ->with('alternatif')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Data untuk chart
        $chartData = $this->getChartData($user->id);

        // Alternatif dengan hasil aktual
        $alternatifWithResult = Alternatif::where('user_id', $user->id)
            ->whereNotNull('hasil_aktual')
            ->count();

        $layakCount = Alternatif::where('user_id', $user->id)
            ->where('hasil_aktual', 'Layak')
            ->count();

        $tidakLayakCount = Alternatif::where('user_id', $user->id)
            ->where('hasil_aktual', 'Tidak Layak')
            ->count();

        return view('dashboard', compact(
            'totalAlternatif',
            'totalKriteria',
            'totalModels',
            'akurasiTertinggi',
            'hasilTerbaru',
            'chartData',
            'alternatifWithResult',
            'layakCount',
            'tidakLayakCount'
        ));
    }

    private function getChartData($userId)
    {
        $hasilSpk = HasilSpk::where('user_id', $userId)
            ->with('alternatif')
            ->orderBy('probabilitas_positif', 'desc')
            ->take(10)
            ->get();

        return [
            'labels' => $hasilSpk->pluck('alternatif.nama_alternatif')->toArray(),
            'positif' => $hasilSpk->pluck('probabilitas_positif')->toArray(),
            'negatif' => $hasilSpk->pluck('probabilitas_negatif')->toArray(),
            'keputusan' => $hasilSpk->pluck('keputusan')->toArray()
        ];
    }

    public function statistik()
    {
        $user = Auth::user();
        
        // Data untuk dashboard statistik
        $data = [
            'alternatif_per_bulan' => $this->getAlternatifPerBulan($user->id),
            'keputusan_distribusi' => $this->getKeputusanDistribusi($user->id),
            'akurasi_per_model' => $this->getAkurasiPerModel($user->id),
            'top_alternatif' => $this->getTopAlternatif($user->id)
        ];

        return response()->json($data);
    }

    private function getAlternatifPerBulan($userId)
    {
        return Alternatif::where('user_id', $userId)
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->map(function($item) {
                return [
                    'bulan' => date('F', mktime(0, 0, 0, $item->bulan, 1)),
                    'total' => $item->total
                ];
            });
    }

    private function getKeputusanDistribusi($userId)
    {
        $hasilSpk = HasilSpk::where('user_id', $userId)->get();
        
        $layak = $hasilSpk->where('keputusan', 'Layak')->count();
        $tidakLayak = $hasilSpk->where('keputusan', 'Tidak Layak')->count();
        
        return [
            ['label' => 'Layak', 'value' => $layak, 'color' => '#2E7D32'],
            ['label' => 'Tidak Layak', 'value' => $tidakLayak, 'color' => '#D32F2F']
        ];
    }

    private function getAkurasiPerModel($userId)
    {
        return NaiveBayesModel::where('user_id', $userId)
            ->orderBy('created_at')
            ->take(10)
            ->get(['akurasi', 'created_at'])
            ->map(function($model) {
                return [
                    'tanggal' => $model->created_at->format('d/m'),
                    'akurasi' => $model->akurasi
                ];
            });
    }

    private function getTopAlternatif($userId)
    {
        return HasilSpk::where('user_id', $userId)
            ->with('alternatif')
            ->orderBy('probabilitas_positif', 'desc')
            ->take(5)
            ->get()
            ->map(function($hasil) {
                return [
                    'nama' => $hasil->alternatif->nama_alternatif,
                    'probabilitas' => number_format($hasil->probabilitas_positif * 100, 1) . '%',
                    'keputusan' => $hasil->keputusan
                ];
            });
    }
}
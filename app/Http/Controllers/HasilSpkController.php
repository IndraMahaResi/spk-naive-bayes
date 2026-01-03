<?php

namespace App\Http\Controllers;

use App\Models\HasilSpk;
use App\Models\Alternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HasilSpkController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $user = Auth::user();
        
        $hasilSpk = HasilSpk::where('user_id', $user->id)
            ->with('alternatif')
            ->when($search, function($query) use ($search) {
                return $query->whereHas('alternatif', function($q) use ($search) {
                    $q->where('nama_alternatif', 'like', "%{$search}%")
                      ->orWhere('kode_alternatif', 'like', "%{$search}%");
                });
            })
            ->orderBy('probabilitas_positif', 'desc')
            ->paginate(10);

        return view('hasil-spk.index', compact('hasilSpk', 'search'));
    }

    public function show($id)
    {
        $hasilSpk = HasilSpk::where('user_id', Auth::id())
            ->with(['alternatif', 'alternatif.nilaiAlternatifs.kriteria'])
            ->findOrFail($id);

        // Hitung statistik
        $statistik = $this->hitungStatistik($hasilSpk);

        return view('hasil-spk.show', compact('hasilSpk', 'statistik'));
    }

    private function hitungStatistik($hasilSpk)
    {
        $nilaiAlternatifs = $hasilSpk->alternatif->nilaiAlternatifs;
        
        $totalNilai = $nilaiAlternatifs->sum('nilai');
        $rataRata = $nilaiAlternatifs->avg('nilai');
        $nilaiTertinggi = $nilaiAlternatifs->max('nilai');
        $nilaiTerendah = $nilaiAlternatifs->min('nilai');

        // Ranking
        $ranking = HasilSpk::where('user_id', Auth::id())
            ->orderBy('probabilitas_positif', 'desc')
            ->pluck('alternatif_id')
            ->search($hasilSpk->alternatif_id) + 1;

        $totalAlternatif = HasilSpk::where('user_id', Auth::id())->count();

        return [
            'total_nilai' => $totalNilai,
            'rata_rata' => number_format($rataRata, 2),
            'nilai_tertinggi' => $nilaiTertinggi,
            'nilai_terendah' => $nilaiTerendah,
            'ranking' => $ranking,
            'total_alternatif' => $totalAlternatif,
            'persentase_ranking' => number_format(($ranking / $totalAlternatif) * 100, 1)
        ];
    }

    public function bandingkan(Request $request)
    {
        $request->validate([
            'alternatif_ids' => 'required|array|min:2|max:5'
        ]);

        $alternatifIds = $request->alternatif_ids;
        $user = Auth::user();

        $hasilSpk = HasilSpk::where('user_id', $user->id)
            ->whereIn('alternatif_id', $alternatifIds)
            ->with(['alternatif', 'alternatif.nilaiAlternatifs.kriteria'])
            ->get();

        if ($hasilSpk->count() < 2) {
            return redirect()->back()->with('error', 'Pilih minimal 2 alternatif untuk dibandingkan');
        }

        return view('hasil-spk.bandingkan', compact('hasilSpk'));
    }
}
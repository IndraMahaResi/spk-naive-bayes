<?php

namespace App\Http\Controllers;

use App\Models\HasilSpk;
use App\Models\Alternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\HasilSpkExport;

class ExportController extends Controller
{
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');
        
        $hasilSpk = HasilSpk::where('user_id', $user->id)
            ->with('alternatif')
            ->when($search, function($query) use ($search) {
                return $query->whereHas('alternatif', function($q) use ($search) {
                    $q->where('nama_alternatif', 'like', "%{$search}%");
                });
            })
            ->orderBy('probabilitas_positif', 'desc')
            ->get();

        $pdf = Pdf::loadView('export.hasil-spk-pdf', [
            'hasilSpk' => $hasilSpk,
            'tanggal' => now()->format('d F Y'),
            'user' => $user
        ])->setPaper('a4', 'landscape');

        return $pdf->download('hasil-spk-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new HasilSpkExport(
            Auth::id(),
            $request->get('search')
        ), 'hasil-spk-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportDetailPdf($id)
    {
        $hasilSpk = HasilSpk::with(['alternatif', 'alternatif.nilaiAlternatifs.kriteria'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('export.detail-alternatif-pdf', [
            'hasil' => $hasilSpk,
            'tanggal' => now()->format('d F Y')
        ]);

        return $pdf->download('detail-alternatif-' . $hasilSpk->alternatif->kode_alternatif . '.pdf');
    }
}
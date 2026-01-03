<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\NilaiAlternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlternatifController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $user = Auth::user();
        
        $alternatifs = Alternatif::where('user_id', $user->id)
            ->when($search, function($query) use ($search) {
                return $query->where('nama_alternatif', 'like', "%{$search}%")
                    ->orWhere('kode_alternatif', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('alternatif.index', compact('alternatifs', 'search'));
    }

    public function create()
    {
        $kriterias = Kriteria::all();
        return view('alternatif.create', compact('kriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_alternatif' => 'required|unique:alternatifs',
            'nama_alternatif' => 'required',
            'nilai.*' => 'required|numeric|min:0|max:100'
        ]);

        $alternatif = Alternatif::create([
            'kode_alternatif' => $request->kode_alternatif,
            'nama_alternatif' => $request->nama_alternatif,
            'deskripsi' => $request->deskripsi,
            'user_id' => Auth::id()
        ]);

        foreach ($request->nilai as $kriteria_id => $nilai) {
            NilaiAlternatif::create([
                'alternatif_id' => $alternatif->id,
                'kriteria_id' => $kriteria_id,
                'nilai' => $nilai
            ]);
        }

        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil ditambahkan');
    }

    public function edit(Alternatif $alternatif)
    {
        $this->authorize('update', $alternatif);
        $kriterias = Kriteria::all();
        $nilaiAlternatifs = $alternatif->nilaiAlternatifs->pluck('nilai', 'kriteria_id');
        
        return view('alternatif.edit', compact('alternatif', 'kriterias', 'nilaiAlternatifs'));
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $this->authorize('update', $alternatif);
        
        $request->validate([
            'nama_alternatif' => 'required',
            'nilai.*' => 'required|numeric|min:0|max:100'
        ]);

        $alternatif->update([
            'nama_alternatif' => $request->nama_alternatif,
            'deskripsi' => $request->deskripsi
        ]);

        foreach ($request->nilai as $kriteria_id => $nilai) {
            NilaiAlternatif::updateOrCreate(
                [
                    'alternatif_id' => $alternatif->id,
                    'kriteria_id' => $kriteria_id
                ],
                ['nilai' => $nilai]
            );
        }

        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil diperbarui');
    }

    public function destroy(Alternatif $alternatif)
    {
        $this->authorize('delete', $alternatif);
        $alternatif->delete();
        
        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil dihapus');
    }
}

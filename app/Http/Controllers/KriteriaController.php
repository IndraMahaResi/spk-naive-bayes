<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $kriterias = Kriteria::when($search, function($query) use ($search) {
            return $query->where('nama_kriteria', 'like', "%{$search}%")
                        ->orWhere('kode_kriteria', 'like', "%{$search}%");
        })
        ->orderBy('kode_kriteria')
        ->paginate(10);

        // Hitung total bobot
        $totalBobot = Kriteria::sum('bobot');

        return view('kriteria.index', compact('kriterias', 'search', 'totalBobot'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kriteria' => 'required|unique:kriterias|max:10',
            'nama_kriteria' => 'required|max:100',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0.01|max:1',
            'keterangan' => 'nullable|max:500',
            'min' => 'nullable|numeric',
            'max' => 'nullable|numeric'
        ]);

        // Cek total bobot tidak melebihi 1
        $totalBobot = Kriteria::sum('bobot') + $request->bobot;
        if ($totalBobot > 1) {
            throw ValidationException::withMessages([
                'bobot' => 'Total bobot semua kriteria tidak boleh melebihi 1. Total saat ini: ' . ($totalBobot - $request->bobot)
            ]);
        }

        Kriteria::create($request->all());

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'kode_kriteria' => 'required|max:10|unique:kriterias,kode_kriteria,' . $kriteria->id,
            'nama_kriteria' => 'required|max:100',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0.01|max:1',
            'keterangan' => 'nullable|max:500',
            'min' => 'nullable|numeric',
            'max' => 'nullable|numeric'
        ]);

        // Cek total bobot tidak melebihi 1 (kecuali bobot kriteria ini)
        $totalBobot = Kriteria::where('id', '!=', $kriteria->id)->sum('bobot') + $request->bobot;
        if ($totalBobot > 1) {
            throw ValidationException::withMessages([
                'bobot' => 'Total bobot semua kriteria tidak boleh melebihi 1.'
            ]);
        }

        $kriteria->update($request->all());

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        // Cek apakah kriteria sudah digunakan
        $digunakan = DB::table('nilai_alternatifs')
            ->where('kriteria_id', $kriteria->id)
            ->exists();

        if ($digunakan) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Kriteria tidak dapat dihapus karena sudah digunakan dalam penilaian alternatif.');
        }

        $kriteria->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }

    public function normalizeBobot()
    {
        $kriterias = Kriteria::all();
        $totalBobot = $kriterias->sum('bobot');

        if ($totalBobot == 0) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Total bobot tidak boleh 0.');
        }

        DB::transaction(function () use ($kriterias, $totalBobot) {
            foreach ($kriterias as $kriteria) {
                $bobotNormalized = $kriteria->bobot / $totalBobot;
                $kriteria->update(['bobot' => $bobotNormalized]);
            }
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Bobot kriteria berhasil dinormalisasi.');
    }
}
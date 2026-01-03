
<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\NormalisasiData;

class NormalisasiService
{
    public function normalisasiMinMax($alternatifId = null)
    {
        $kriterias = Kriteria::all();
        $alternatifs = $alternatifId 
            ? Alternatif::where('id', $alternatifId)->get()
            : Alternatif::all();

        foreach ($alternatifs as $alternatif) {
            foreach ($kriterias as $kriteria) {
                $nilai = $alternatif->nilaiAlternatifs
                    ->where('kriteria_id', $kriteria->id)
                    ->first()->nilai ?? 0;

                // Cari nilai min dan max untuk kriteria ini
                $nilais = $alternatifs->flatMap(function($alt) use ($kriteria) {
                    return $alt->nilaiAlternatifs->where('kriteria_id', $kriteria->id);
                })->pluck('nilai');

                $min = $nilais->min();
                $max = $nilais->max();

                // Normalisasi berdasarkan jenis kriteria
                if ($kriteria->jenis == 'benefit') {
                    $normalized = $max != $min ? ($nilai - $min) / ($max - $min) : 1;
                } else { // cost
                    $normalized = $max != $min ? ($max - $nilai) / ($max - $min) : 1;
                }

                // Simpan hasil normalisasi
                NormalisasiData::updateOrCreate(
                    [
                        'alternatif_id' => $alternatif->id,
                        'kriteria_id' => $kriteria->id
                    ],
                    [
                        'nilai_asli' => $nilai,
                        'nilai_normalisasi' => $normalized
                    ]
                );
            }
        }

        return true;
    }

    public function normalisasiZScore($alternatifId = null)
    {
        $kriterias = Kriteria::all();
        $alternatifs = $alternatifId 
            ? Alternatif::where('id', $alternatifId)->get()
            : Alternatif::all();

        foreach ($kriterias as $kriteria) {
            $nilais = $alternatifs->map(function($alt) use ($kriteria) {
                return $alt->nilaiAlternatifs
                    ->where('kriteria_id', $kriteria->id)
                    ->first()->nilai ?? 0;
            });

            $mean = $nilais->avg();
            $stdDev = $this->hitungStandarDeviasi($nilais->toArray());

            foreach ($alternatifs as $alternatif) {
                $nilai = $alternatif->nilaiAlternatifs
                    ->where('kriteria_id', $kriteria->id)
                    ->first()->nilai ?? 0;

                $normalized = $stdDev != 0 ? ($nilai - $mean) / $stdDev : 0;

                NormalisasiData::updateOrCreate(
                    [
                        'alternatif_id' => $alternatif->id,
                        'kriteria_id' => $kriteria->id
                    ],
                    [
                        'nilai_asli' => $nilai,
                        'nilai_normalisasi' => $normalized
                    ]
                );
            }
        }

        return true;
    }

    private function hitungStandarDeviasi($array)
    {
        $n = count($array);
        if ($n <= 1) return 0;

        $mean = array_sum($array) / $n;
        $sumSquares = 0;

        foreach ($array as $value) {
            $sumSquares += pow($value - $mean, 2);
        }

        return sqrt($sumSquares / ($n - 1));
    }
}
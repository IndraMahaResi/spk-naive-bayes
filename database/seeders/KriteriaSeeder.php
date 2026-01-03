<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $kriterias = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Nilai Akademik (IPK)',
                'jenis' => 'benefit',
                'bobot' => 0.25,
                'keterangan' => 'Skala 0-4, dikonversi ke 0-100',
                'min' => 0,
                'max' => 100
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Pengalaman Kerja',
                'jenis' => 'benefit',
                'bobot' => 0.20,
                'keterangan' => 'Dalam tahun, maksimal 10 tahun = 100',
                'min' => 0,
                'max' => 100
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Skill Teknis',
                'jenis' => 'benefit',
                'bobot' => 0.15,
                'keterangan' => 'Hasil tes skill teknis',
                'min' => 0,
                'max' => 100
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Soft Skill',
                'jenis' => 'benefit',
                'bobot' => 0.15,
                'keterangan' => 'Komunikasi, teamwork, leadership',
                'min' => 0,
                'max' => 100
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Usia',
                'jenis' => 'cost',
                'bobot' => 0.10,
                'keterangan' => 'Semakin muda semakin baik',
                'min' => 20,
                'max' => 50
            ],
            [
                'kode_kriteria' => 'C6',
                'nama_kriteria' => 'Gaji yang Diharapkan',
                'jenis' => 'cost',
                'bobot' => 0.10,
                'keterangan' => 'Dalam juta rupiah, semakin rendah semakin baik',
                'min' => 3,
                'max' => 20
            ],
            [
                'kode_kriteria' => 'C7',
                'nama_kriteria' => 'Lokasi',
                'jenis' => 'benefit',
                'bobot' => 0.05,
                'keterangan' => 'Kesesuaian lokasi kerja',
                'min' => 0,
                'max' => 100
            ]
        ];

        foreach ($kriterias as $kriteria) {
            Kriteria::create($kriteria);
        }

        $this->command->info('✅ ' . count($kriterias) . ' kriteria berhasil dibuat!');
    }
}
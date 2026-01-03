<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@spk.com',
            'password' => bcrypt('password'),
        ]);

        // Create sample criteria
        Kriteria::create([
            'kode_kriteria' => 'C1',
            'nama_kriteria' => 'Nilai Akademik',
            'jenis' => 'benefit',
            'bobot' => 0.3,
        ]);

        Kriteria::create([
            'kode_kriteria' => 'C2',
            'nama_kriteria' => 'Pengalaman Kerja',
            'jenis' => 'benefit',
            'bobot' => 0.25,
        ]);

        Kriteria::create([
            'kode_kriteria' => 'C3',
            'nama_kriteria' => 'Keterampilan',
            'jenis' => 'benefit',
            'bobot' => 0.2,
        ]);

        Kriteria::create([
            'kode_kriteria' => 'C4',
            'nama_kriteria' => 'Usia',
            'jenis' => 'cost',
            'bobot' => 0.15,
        ]);

        Kriteria::create([
            'kode_kriteria' => 'C5',
            'nama_kriteria' => 'Gaji yang Diharapkan',
            'jenis' => 'cost',
            'bobot' => 0.1,
        ]);
    }
}
<?php

namespace App\Console\Commands;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\NilaiAlternatif;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateTestData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:generate 
                            {count=50 : Jumlah data alternatif yang akan dibuat}
                            {--user=1 : ID user pemilik data}
                            {--training=70 : Persentase data training}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Generate data testing untuk sistem SPK Naive Bayes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = $this->argument('count');
        $userId = $this->option('user');
        $trainingPercentage = $this->option('training');
        
        // Validasi input
        if (!is_numeric($count) || $count < 1) {
            $this->error('Jumlah data harus angka positif!');
            return 1;
        }

        if ($trainingPercentage < 0 || $trainingPercentage > 100) {
            $this->error('Persentase training harus antara 0-100!');
            return 1;
        }

        $this->info("Membuat {$count} data alternatif untuk user ID {$userId}...");
        $this->info("Training data: {$trainingPercentage}%");

        // Pastikan ada kriteria
        $kriterias = Kriteria::all();
        if ($kriterias->isEmpty()) {
            $this->error('Tidak ada kriteria. Jalankan db:seed terlebih dahulu!');
            return 1;
        }

        $this->info("Menggunakan {$kriterias->count()} kriteria:");
        foreach ($kriterias as $kriteria) {
            $this->line("  - {$kriteria->kode_kriteria}: {$kriteria->nama_kriteria} ({$kriteria->jenis})");
        }

        // Mulai transaction
        DB::beginTransaction();

        try {
            $bar = $this->output->createProgressBar($count);
            
            for ($i = 1; $i <= $count; $i++) {
                // Tentukan status training/testing
                $isTraining = $i <= ($count * $trainingPercentage / 100);
                
                // Buat alternatif
                $alternatif = Alternatif::create([
                    'kode_alternatif' => 'ALT' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'nama_alternatif' => 'Kandidat ' . $this->generateName(),
                    'deskripsi' => 'Kandidat untuk posisi yang direkrut. ' . 
                                  $this->generateDescription(),
                    'user_id' => $userId,
                    'status_training' => $isTraining ? 'training' : 'testing',
                    'hasil_aktual' => $this->generateHasilAktual()
                ]);

                // Beri nilai untuk setiap kriteria
                foreach ($kriterias as $kriteria) {
                    $nilai = $this->generateNilai($kriteria, $alternatif->hasil_aktual);
                    
                    NilaiAlternatif::create([
                        'alternatif_id' => $alternatif->id,
                        'kriteria_id' => $kriteria->id,
                        'nilai' => $nilai
                    ]);
                }

                $bar->advance();
            }

            DB::commit();
            $bar->finish();
            
            $this->newLine(2);
            $this->info('✅ Data berhasil dibuat!');
            
            // Tampilkan summary
            $this->table(
                ['Statistik', 'Jumlah'],
                [
                    ['Total Alternatif', $count],
                    ['Training Data', Alternatif::where('status_training', 'training')->count()],
                    ['Testing Data', Alternatif::where('status_training', 'testing')->count()],
                    ['Layak', Alternatif::where('hasil_aktual', 'Layak')->count()],
                    ['Tidak Layak', Alternatif::where('hasil_aktual', 'Tidak Layak')->count()]
                ]
            );

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Gagal membuat data: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * Generate nama acak untuk kandidat
     */
    private function generateName()
    {
        $firstNames = ['Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi', 'Indra', 'Joko'];
        $lastNames = ['Santoso', 'Wijaya', 'Kusuma', 'Pratama', 'Setiawan', 'Hidayat', 'Nugroho', 'Saputra', 'Wibowo', 'Yulianto'];
        
        return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }

    /**
     * Generate deskripsi acak
     */
    private function generateDescription()
    {
        $descriptions = [
            'Memiliki pengalaman kerja yang relevan.',
            'Lulusan universitas ternama dengan IPK memuaskan.',
            'Menguasai berbagai keterampilan teknis.',
            'Memiliki sertifikasi profesional di bidangnya.',
            'Berkomunikasi dengan baik dalam tim.',
            'Memiliki kemampuan problem solving yang baik.',
            'Berpengalaman dalam manajemen proyek.',
            'Menguasai bahasa asing dengan baik.',
            'Memiliki portofolio yang mengesankan.',
            'Aktif dalam organisasi profesional.'
        ];
        
        return $descriptions[array_rand($descriptions)];
    }

    /**
     * Generate hasil aktual dengan probabilitas 60% Layak, 40% Tidak Layak
     */
    private function generateHasilAktual()
    {
        return rand(1, 100) <= 60 ? 'Layak' : 'Tidak Layak';
    }

    /**
     * Generate nilai berdasarkan kriteria dan hasil aktual
     */
    private function generateNilai($kriteria, $hasilAktual)
    {
        // Nilai cenderung lebih tinggi untuk kandidat Layak
        $baseValue = $hasilAktual == 'Layak' ? 70 : 50;
        
        // Tambah variasi random
        $variation = rand(-15, 15);
        
        // Pastikan dalam range 0-100
        $nilai = max(0, min(100, $baseValue + $variation));
        
        // Round ke kelipatan 5 untuk lebih realistis
        return round($nilai / 5) * 5;
    }
}
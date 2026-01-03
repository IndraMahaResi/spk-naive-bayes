
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tambah kolom training data di alternatif
        Schema::table('alternatifs', function (Blueprint $table) {
            $table->enum('status_training', ['training', 'testing'])->default('testing');
            $table->enum('hasil_aktual', ['Layak', 'Tidak Layak'])->nullable();
        });

        // Tabel untuk menyimpan model Naive Bayes
        Schema::create('naive_bayes_models', function (Blueprint $table) {
            $table->id();
            $table->decimal('probabilitas_positif', 10, 8);
            $table->decimal('probabilitas_negatif', 10, 8);
            $table->json('likelihood_positif'); // JSON untuk menyimpan likelihood
            $table->json('likelihood_negatif');
            $table->decimal('akurasi', 5, 2)->nullable();
            $table->integer('user_id');
            $table->timestamps();
        });

        // Tabel untuk log perhitungan
        Schema::create('perhitungan_logs', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_perhitungan');
            $table->text('parameter');
            $table->decimal('waktu_eksekusi', 8, 2);
            $table->integer('user_id');
            $table->timestamps();
        });

        // Tabel untuk normalisasi data
        Schema::create('normalisasi_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained();
            $table->foreignId('kriteria_id')->constrained();
            $table->decimal('nilai_asli', 8, 2);
            $table->decimal('nilai_normalisasi', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('alternatifs', function (Blueprint $table) {
            $table->dropColumn(['status_training', 'hasil_aktual']);
        });
        
        Schema::dropIfExists('naive_bayes_models');
        Schema::dropIfExists('perhitungan_logs');
        Schema::dropIfExists('normalisasi_data');
    }
};
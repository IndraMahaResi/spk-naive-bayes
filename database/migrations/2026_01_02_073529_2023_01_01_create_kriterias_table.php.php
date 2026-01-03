<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kriteria');
            $table->string('nama_kriteria');
            $table->enum('jenis', ['benefit', 'cost']);
            $table->decimal('bobot', 5, 2);
            $table->timestamps();
        });

        Schema::create('alternatifs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_alternatif');
            $table->string('nama_alternatif');
            $table->text('deskripsi')->nullable();
            $table->integer('user_id'); // Untuk filter per user
            $table->timestamps();
        });

        Schema::create('nilai_alternatifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained();
            $table->foreignId('kriteria_id')->constrained();
            $table->decimal('nilai', 8, 2);
            $table->timestamps();
        });

        Schema::create('hasil_spk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained();
            $table->decimal('probabilitas_positif', 10, 8);
            $table->decimal('probabilitas_negatif', 10, 8);
            $table->string('keputusan');
            $table->integer('user_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_alternatifs');
        Schema::dropIfExists('alternatifs');
        Schema::dropIfExists('kriterias');
        Schema::dropIfExists('hasil_spk');
    }
};
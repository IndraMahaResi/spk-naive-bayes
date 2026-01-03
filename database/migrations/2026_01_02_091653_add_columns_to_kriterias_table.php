<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kriterias', function (Blueprint $table) {
            $table->text('keterangan')->nullable()->after('bobot');
            $table->decimal('min', 8, 2)->nullable()->after('keterangan');
            $table->decimal('max', 8, 2)->nullable()->after('min');
        });
    }

    public function down(): void
    {
        Schema::table('kriterias', function (Blueprint $table) {
            $table->dropColumn(['keterangan', 'min', 'max']);
        });
    }
};

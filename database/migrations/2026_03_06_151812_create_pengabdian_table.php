<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengabdian', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('tim_pengabdi')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('prodi')->nullable();
            $table->year('tahun')->nullable();
            $table->string('skema')->nullable();
            $table->string('sumber_dana')->nullable();
            $table->double('jumlah_pendanaan')->nullable();
            $table->text('luaran')->nullable();
            $table->string('link_luaran')->nullable();
            $table->string('laporan_akhir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengabdian');
    }
};

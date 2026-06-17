<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hki_details', function (Blueprint $table) {

            $table->id();

            // informasi HKI
            $table->string('jenis_hki');
            $table->string('sub_jenis')->nullable();

            $table->string('judul');

            $table->longText('uraian')->nullable();

            $table->date('tanggal_pengumuman')->nullable();

            $table->string('kota_pengumuman')->nullable();

            $table->string('no_hki')->nullable();

            // dokumen
            $table->string('file_ciptaan')->nullable();

            $table->string('file_ktp')->nullable();

            $table->string('file_ttd')->nullable();

            // admin
            $table->enum('status', [
                'draft',
                'process',
                'approved',
                'rejected'
            ])->default('process');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hki_details');
    }
};
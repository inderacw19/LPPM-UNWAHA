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
        Schema::create('submission_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('submission_id')
                ->constrained('submissions')
                ->cascadeOnDelete();

            $table->enum('member_type', [
                'dosen',
                'mahasiswa'
            ]);

            $table->unsignedBigInteger('dosen_id')->nullable();

            $table->string('name');
            $table->string('faculty')->nullable();
            $table->string('study_program')->nullable();

            $table->enum('role', [
                'ketua',
                'anggota'
            ]);

            $table->unsignedInteger('order_no')->default(1);

            $table->timestamps();

            $table->index('submission_id');
            $table->index('member_type');
            $table->index('role');
            $table->index('dosen_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_members');
    }
};
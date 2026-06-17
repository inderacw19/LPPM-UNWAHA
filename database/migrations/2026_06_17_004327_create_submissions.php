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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();

            $table->string('type')->comment('hibah');
            $table->string('number')->unique()->comment('HIBAH-2026-0001');

            $table->string('title');
            $table->year('year');
            $table->text('summary')->nullable();

            $table->enum('status', [
                'pending',
                'revision',
                'approved',
                'published'
            ])->default('pending');

            $table->text('notes')->nullable();

            $table->string('submitter_email');

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('published_at')->nullable();

            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
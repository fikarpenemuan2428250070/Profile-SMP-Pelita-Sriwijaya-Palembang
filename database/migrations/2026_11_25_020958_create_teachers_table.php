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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nip')->nullable();
            $table->string('subject'); // Mata pelajaran / jabatan
            $table->string('status')->default('Guru Tetap'); // Guru Tetap, Wali Kelas, Staf TU
            $table->string('photo')->nullable();
            $table->boolean('is_featured')->default(false); // Tampil di beranda
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};

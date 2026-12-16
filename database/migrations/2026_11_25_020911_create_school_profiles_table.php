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
        Schema::create('school_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->default('SMP Pelita Sriwijaya Palembang');
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_image')->nullable();
            $table->string('accreditation')->default('Terakreditasi A');
            $table->string('curriculum')->default('Kurikulum Merdeka');
            $table->string('principal_name');
            $table->text('principal_quote');
            $table->string('principal_photo')->nullable();
            $table->longText('history');
            $table->longText('vision_mission');
            $table->longText('facilities');
            $table->text('address');
            $table->string('phone');
            $table->string('whatsapp');
            $table->string('email');
            $table->string('operating_hours')->default('Senin - Jumat, 07.00 - 15.00 WIB');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_profiles');
    }
};

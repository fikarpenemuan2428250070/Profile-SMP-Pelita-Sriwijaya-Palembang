<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('welcome_text')->nullable()->after('school_subname');
        });

        // Isi nilai awal sesuai teks sebelumnya agar tidak langsung hilang sebelum diedit admin
        DB::table('school_profiles')->get()->each(function ($profile) {
            DB::table('school_profiles')
                ->where('id', $profile->id)
                ->update([
                    'welcome_text' => 'Selamat datang di website resmi ' . ($profile->school_name ?? 'SMP Pelita Sriwijaya Palembang'),
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn('welcome_text');
        });
    }
};
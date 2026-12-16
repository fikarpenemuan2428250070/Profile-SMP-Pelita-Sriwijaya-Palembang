<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('extracurriculars', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('name');
            $table->string('advisor')->nullable()->after('schedule');
        });

        Schema::table('school_profiles', function (Blueprint $table) {
            $table->text('google_maps_url')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('extracurriculars', function (Blueprint $table) {
            $table->dropColumn(['logo', 'advisor']);
        });

        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn('google_maps_url');
        });
    }
};
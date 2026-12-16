<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('school_logo')->nullable()->after('school_name');
            $table->string('school_subname')->default('PALEMBANG')->after('school_logo');
            $table->string('principal_photo_size')->default('large')->after('principal_photo'); // large, medium, compact
            $table->string('font_family')->default('Plus Jakarta Sans')->after('operating_hours');
            $table->string('font_scale')->default('normal')->after('font_family'); // small, normal, large
            $table->string('hero_title_size')->default('normal')->after('font_scale'); // normal, large, xlarge
            $table->string('primary_color', 20)->default('#0B1E3B')->after('hero_title_size');
            $table->string('accent_color', 20)->default('#D9A536')->after('primary_color');
        });
    }

    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'school_logo',
                'school_subname',
                'principal_photo_size',
                'font_family',
                'font_scale',
                'hero_title_size',
                'primary_color',
                'accent_color',
            ]);
        });
    }
};
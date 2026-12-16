<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('ekskul_bg_image')->nullable()->after('google_maps_url');
            $table->string('ekskul_title')->nullable()->after('ekskul_bg_image');
            $table->text('ekskul_subtitle')->nullable()->after('ekskul_title');
        });

        Schema::table('extracurriculars', function (Blueprint $table) {
            $table->json('gallery')->nullable()->after('image');
            $table->string('image_position', 20)->default('center')->after('gallery'); // top, center, bottom
            $table->string('image_fit', 20)->default('cover')->after('image_position'); // cover, contain
        });
    }

    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn(['ekskul_bg_image', 'ekskul_title', 'ekskul_subtitle']);
        });

        Schema::table('extracurriculars', function (Blueprint $table) {
            $table->dropColumn(['gallery', 'image_position', 'image_fit']);
        });
    }
};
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
        Schema::table('banners', function (Blueprint $table) {
            $table->string('video_type', 20)->default('upload')->after('banner_type');
            $table->string('vimeo_url', 500)->nullable()->after('mobile_video');
            $table->string('mobile_vimeo_url', 500)->nullable()->after('vimeo_url');
        });

        Schema::table('banner_translations', function (Blueprint $table) {
            $table->string('vimeo_url', 500)->nullable()->after('mobile_video');
            $table->string('mobile_vimeo_url', 500)->nullable()->after('vimeo_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['video_type', 'vimeo_url', 'mobile_vimeo_url']);
        });

        Schema::table('banner_translations', function (Blueprint $table) {
            $table->dropColumn(['vimeo_url', 'mobile_vimeo_url']);
        });
    }
};

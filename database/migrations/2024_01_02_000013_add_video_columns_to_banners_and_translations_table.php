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
            $table->string('banner_type', 20)->default('image')->after('name');
            $table->integer('video')->nullable()->after('mobile_image');
            $table->integer('mobile_video')->nullable()->after('video');
        });

        Schema::table('banner_translations', function (Blueprint $table) {
            $table->integer('video')->nullable()->after('mobile_image');
            $table->integer('mobile_video')->nullable()->after('video');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['banner_type', 'video', 'mobile_video']);
        });

        Schema::table('banner_translations', function (Blueprint $table) {
            $table->dropColumn(['video', 'mobile_video']);
        });
    }
};

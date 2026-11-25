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
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'banner_image')) {
                $table->string('banner_image', 255)->nullable()->after('image');
            }
            if (!Schema::hasColumn('services', 'gallery_images')) {
                $table->text('gallery_images')->nullable()->after('banner_image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'gallery_images')) {
                $table->dropColumn('gallery_images');
            }
            if (Schema::hasColumn('services', 'banner_image')) {
                $table->dropColumn('banner_image');
            }
        });
    }
};

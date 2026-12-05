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
        Schema::create('banner_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('banner_id')->constrained('banners')->onDelete('cascade');
            $table->string('lang', 10);
            $table->string('name', 191)->nullable();
            $table->string('title', 255)->nullable();
            $table->string('sub_title', 255)->nullable();
            $table->string('btn_text', 255)->nullable();
            $table->integer('image')->nullable();
            $table->integer('mobile_image')->nullable();
            $table->timestamps();

            $table->unique(['banner_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_translations');
    }
};

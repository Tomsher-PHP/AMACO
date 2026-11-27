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
        Schema::dropIfExists('home_sliders');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('home_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->enum('slider_type', ['video', 'image'])->nullable();
            $table->string('video', 255)->nullable();
            $table->string('mobile_video', 255)->nullable();
            $table->integer('image')->nullable();
            $table->integer('mobile_image')->nullable();
            $table->string('title', 191)->nullable();
            $table->string('sub_title', 191)->nullable();
            $table->string('btn_text', 191)->nullable();
            $table->string('link_type', 191)->nullable();
            $table->string('link_ref', 191)->nullable();
            $table->integer('link_ref_id')->nullable();
            $table->string('link', 191)->nullable();
            $table->integer('sort_order')->default(1);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }
};

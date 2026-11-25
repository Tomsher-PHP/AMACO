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
        Schema::create('page_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('page_id');
            $table->string('lang', 10);
            $table->string('title', 255)->nullable();
            $table->longText('content')->nullable();
            $table->string('sub_title', 255)->nullable();
            $table->string('title1', 255)->nullable();
            $table->string('title2', 255)->nullable();
            $table->string('title3', 255)->nullable();
            $table->string('heading1', 255)->nullable();
            $table->longText('content1')->nullable();
            $table->string('heading2', 255)->nullable();
            $table->string('image1', 191)->nullable();
            $table->string('image2', 191)->nullable();
            $table->longText('content2')->nullable();
            $table->string('heading3', 255)->nullable();
            $table->longText('content3')->nullable();
            $table->text('content4')->nullable();
            $table->text('content5')->nullable();
            $table->string('heading4', 255)->nullable();
            $table->string('heading5', 255)->nullable();
            $table->string('heading6', 255)->nullable();
            $table->string('heading7', 255)->nullable();
            $table->string('heading8', 255)->nullable();
            $table->string('heading9', 255)->nullable();
            $table->string('meta_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->text('keywords')->nullable();
            $table->string('og_title', 255)->nullable();
            $table->text('og_description')->nullable();
            $table->string('twitter_title', 255)->nullable();
            $table->text('twitter_description')->nullable();
            $table->timestamps();

            $table->foreign('page_id')->references('id')->on('pages')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_translations');
    }
};

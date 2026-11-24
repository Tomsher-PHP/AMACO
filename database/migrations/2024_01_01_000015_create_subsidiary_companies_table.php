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
        Schema::create('subsidiary_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('slug', 191)->unique();
            $table->string('tagline', 191)->nullable();
            $table->text('short_description')->nullable();
            $table->longText('overview')->nullable();
            $table->string('banner_image', 191)->nullable();
            $table->string('banner_heading', 191)->nullable();
            $table->text('banner_subtitle')->nullable();
            $table->string('website_url', 2048)->nullable();
            $table->string('website_button_text', 191)->default('Visit Official Website');
            $table->json('services')->nullable();
            $table->json('highlights')->nullable();
            $table->json('documents')->nullable();
            $table->string('enquiry_email', 191)->nullable();
            $table->boolean('enquiry_enabled')->default(true);
            $table->string('meta_title', 191)->nullable();
            $table->text('meta_description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 191)->default('draft')->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subsidiary_companies');
    }
};

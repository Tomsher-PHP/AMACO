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
        Schema::table('subsidiary_companies', function (Blueprint $table) {
            $table->longText('data')->nullable()->after('overview');
            $table->unsignedBigInteger('faq_category_id')->nullable()->after('enquiry_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subsidiary_companies', function (Blueprint $table) {
            $table->dropColumn(['data', 'faq_category_id']);
        });
    }
};

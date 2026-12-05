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
        if (!Schema::hasTable('subsidiary_enquiries')) {
            Schema::create('subsidiary_enquiries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('subsidiary_company_id')->index();
                $table->string('name', 150);
                $table->string('email', 255);
                $table->string('phone', 40)->nullable();
                $table->string('subject', 255)->nullable();
                $table->text('message');
                $table->string('status', 50)->default('new')->index();
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subsidiary_enquiries');
    }
};

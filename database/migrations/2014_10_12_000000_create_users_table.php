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
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_type', 20)->default('customer');
            $table->string('name', 191);
            $table->string('email', 191)->nullable()->unique();
            $table->string('phone', 20)->nullable();
            $table->tinyInteger('banned')->default(0);
            $table->string('password', 191)->nullable();
            $table->string('remember_token', 255)->nullable();
            $table->string('otp', 50)->nullable();
            $table->timestamp('otp_expiry')->nullable();
            $table->boolean('is_phone_verified')->default(false);
            $table->timestamp('email_verified_at')->nullable();
            $table->text('verification_code')->nullable();
            $table->integer('status')->default(0);
            $table->string('device_token', 255)->nullable();
            $table->string('avatar', 256)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

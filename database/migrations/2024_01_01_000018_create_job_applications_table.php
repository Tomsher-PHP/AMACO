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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained('job_vacancies')->onDelete('cascade');
            $table->string('candidate_name', 191);
            $table->string('email', 191)->index();
            $table->string('phone', 191)->nullable();
            $table->longText('cover_letter')->nullable();
            $table->string('cv_path', 191);
            $table->string('cv_original_name', 191)->nullable();
            $table->string('status', 191)->default('submitted')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['job_vacancy_id', 'status'], 'job_applications_job_vacancy_id_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('service_subsidiaries')) {
            Schema::create('service_subsidiaries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
                $table->foreignId('subsidiary_company_id')->constrained('subsidiary_companies')->onDelete('cascade');
                $table->timestamps();

                $table->unique(['service_id', 'subsidiary_company_id']);
            });
        }

        // Migrate any existing subsidiary_id associations from services
        if (Schema::hasTable('services')) {
            $existing = DB::table('services')
                ->whereNotNull('subsidiary_id')
                ->where('subsidiary_id', '>', 0)
                ->get(['id', 'subsidiary_id']);

            foreach ($existing as $row) {
                if (DB::table('subsidiary_companies')->where('id', $row->subsidiary_id)->exists()) {
                    DB::table('service_subsidiaries')->updateOrInsert(
                        [
                            'service_id' => $row->id,
                            'subsidiary_company_id' => $row->subsidiary_id,
                        ],
                        [
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_subsidiaries');
    }
};

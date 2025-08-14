<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shamsi_configs', function (Blueprint $table) {
            $table->id();
            $table->integer('year_offset')->default(621);
            $table->tinyInteger('nowruz_month')->default(3);
            $table->tinyInteger('nowruz_day')->default(21);
            $table->json('leap_year_pattern')->default(json_encode([1, 5, 9, 13, 17, 22, 26, 30]));
            $table->integer('current_shamsi_year')->default(1404);
            $table->integer('current_gregorian_year')->default(2025);
            $table->json('month_days')->default(json_encode([31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29]));
            $table->json('year_adjustments')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Insert default configuration
        DB::table('shamsi_configs')->insert([
            'year_offset' => 621,
            'nowruz_month' => 3,
            'nowruz_day' => 21,
            'leap_year_pattern' => json_encode([1, 5, 9, 13, 17, 22, 26, 30]),
            'current_shamsi_year' => 1404,
            'current_gregorian_year' => 2025,
            'month_days' => json_encode([31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29]),
            'year_adjustments' => json_encode(['2024' => 1403, '2025' => 1404]),
            'notes' => 'Default Shamsi configuration',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shamsi_configs');
    }
};

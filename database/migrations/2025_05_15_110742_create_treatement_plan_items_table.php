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
        Schema::create('treatement_plan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('treatment_plan_id')->constrained('treatement_plans');
            $table->string('tooth_number')->nullable();
            $table->foreignId('service_id')->constrained('services');
            $table->decimal('services_price'); // maybe the servies price change over time and a record should be remain
            $table->string('quadrant')->nullable();
            $table->text('note')->nullable();
            $table->boolean('is_general_service')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treatement_plan_items');
    }
};

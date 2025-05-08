<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**   
     *     Run thmigrationse .
     */    
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('surname');
            $table->integer('age')->nullable();
            $table->enum('sex', ['M', 'F']);
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed', 'unknown'])->nullable();
            $table->string('phone', 20)->nullable();
            $table->enum('blood_type', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Unknown'])->nullable();
            $table->string('address')->nullable();
            $table->string('patient_code', 50)->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};

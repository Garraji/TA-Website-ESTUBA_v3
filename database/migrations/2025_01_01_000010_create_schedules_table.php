<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        
        
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('class_grade'); 
            $table->json('data');                       
            $table->string('academic_year')->default('2024/2025');
            $table->timestamps();

            $table->unique(['class_grade', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};

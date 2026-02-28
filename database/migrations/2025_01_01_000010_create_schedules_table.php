<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jadwal pelajaran: 1 row per kelas, data as JSON
        // JSON structure: { "07.00 – 07.35": { "Senin": "Mapel", ... }, ... }
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('class_grade'); // 1-6
            $table->json('data');                       // jadwal grid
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

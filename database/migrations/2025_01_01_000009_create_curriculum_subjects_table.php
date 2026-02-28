<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->default('bi bi-book');
            $table->text('description')->nullable();
            $table->string('grade');          // "Kelas 1-6", "Kelas 4-6", etc.
            $table->string('hours_per_week'); // "4 Jam/Minggu"
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_subjects');
    }
};

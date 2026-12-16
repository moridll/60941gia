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
        Schema::create('sprints', function (Blueprint $table) {
            $table->id();
            // Спринт всегда принадлежит проекту; удаление проекта
            // каскадно удаляет его спринты (и через них — задачи).
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            // Жизненный цикл спринта: planned, active, finished
            $table->string('status', 20)->default('planned');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE sprints ADD CONSTRAINT sprints_end_after_start CHECK (end_date >= start_date)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sprints');
    }
};

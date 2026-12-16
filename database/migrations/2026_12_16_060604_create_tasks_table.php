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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            // Задача всегда принадлежит проекту (даже в бэклоге, до спринта)
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            // Спринт назначается на планировании; NULL — задача в бэклоге
            $table->foreignId('sprint_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('status_id')->constrained('task_statuses');
            $table->foreignId('type_id')->constrained('task_types');
            // Исполнитель и автор задачи (nullable: задача может быть не назначена)
            $table->foreignId('assignee_id')->nullable()->constrained('users');
            $table->foreignId('creator_id')->nullable()->constrained('users');
            $table->string('title');
            $table->text('description')->nullable();
            // Приоритет: 1 = low, 2 = medium, 3 = high, 4 = critical
            $table->smallInteger('priority')->default(2);
            // Оценка в story points (бывают дробные: 0.5, 1, 2, 3, 5)
            $table->decimal('story_points', 5, 1)->nullable();
            $table->date('due_date')->nullable();
            $table->timestamps();

            // Главная выборка доски: задачи спринта, сгруппированные по статусу
            $table->index(['sprint_id', 'status_id']);
        });

        DB::statement('ALTER TABLE tasks ADD CONSTRAINT tasks_priority_in_range CHECK (priority >= 1 AND priority <= 4)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

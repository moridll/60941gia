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
        // Справочник меток (тегов) задач
        Schema::create('labels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            // Цвет метки для отображения на доске (#RRGGBB)
            $table->string('color', 7)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('labels');
    }
};

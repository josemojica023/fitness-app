<?php
// database/migrations/2024_01_01_000002_create_trainings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('instructions')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('video_url')->nullable();
            $table->enum('category', ['stretch', 'strength', 'cardio', 'yoga', 'breathing', 'posture'])->default('stretch');
            $table->enum('difficulty', ['easy', 'moderate', 'hard'])->default('easy');
            $table->integer('duration_seconds')->default(60);
            $table->integer('calories_per_minute')->default(3);
            $table->boolean('is_active')->default(true);
            $table->boolean('requires_equipment')->default(false);
            $table->string('equipment_needed')->nullable();
            $table->integer('sort_order')->default(0);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};

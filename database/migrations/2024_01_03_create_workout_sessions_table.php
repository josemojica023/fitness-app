<?php
// database/migrations/2024_01_01_000003_create_workout_sessions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workout_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('training_id')->constrained()->onDelete('cascade');
            $table->integer('duration_seconds');
            $table->integer('calories_burned')->default(0);
            $table->enum('status', ['completed', 'partial', 'skipped'])->default('completed');
            $table->tinyInteger('hour_slot')->comment('0-23 representing the hour of the day');
            $table->date('session_date');
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->integer('rating')->nullable()->comment('1-5 user rating');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_sessions');
    }
};

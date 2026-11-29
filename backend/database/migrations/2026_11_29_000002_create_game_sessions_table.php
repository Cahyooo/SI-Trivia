<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_sessions', function (Blueprint $table): void {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('nickname', 30);
            $table->unsignedTinyInteger('mode_minutes');
            $table->unsignedInteger('score')->default(0);
            $table->string('status', 20)->default('in_progress')->index();
            $table->unsignedSmallInteger('question_number')->default(1);
            $table->foreignId('current_question_id')->nullable()->constrained('questions')->nullOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('ends_at')->index();
            $table->timestamp('completed_at')->nullable()->index();
            $table->timestamps();

            $table->index(['mode_minutes', 'status', 'score']);
            $table->index(['nickname', 'mode_minutes']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};

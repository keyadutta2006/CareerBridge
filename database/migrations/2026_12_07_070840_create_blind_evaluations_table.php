<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blind_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('evaluator_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('technical_score');
            $table->unsignedTinyInteger('communication_score');
            $table->unsignedTinyInteger('problem_solving_score');
            $table->unsignedTinyInteger('cultural_fit_score');
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->text('overall_feedback')->nullable();
            $table->enum('recommendation', ['strong_hire', 'hire', 'no_hire', 'strong_no_hire'])->nullable();
            $table->boolean('is_anonymous')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blind_evaluations');
    }
};
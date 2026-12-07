<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_memories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->dateTime('interview_date');
            $table->string('interview_type');
            $table->string('recording_url')->nullable();
            $table->text('transcript')->nullable();
            $table->text('ai_summary')->nullable();
            $table->json('key_topics')->nullable();
            $table->json('feedback')->nullable();
            $table->string('share_token')->unique()->nullable();
            $table->timestamp('shared_at')->nullable();
            $table->boolean('is_shared')->default(false);
            $table->enum('status', ['recorded', 'processing', 'ready', 'shared'])->default('recorded');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_memories');
    }
};
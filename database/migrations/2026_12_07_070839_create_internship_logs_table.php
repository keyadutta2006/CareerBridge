<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('week_number');
            $table->date('week_start_date');
            $table->date('week_end_date');
            $table->text('activities');
            $table->text('learnings');
            $table->text('challenges')->nullable();
            $table->integer('hours_worked')->default(0);
            $table->boolean('mentor_signed_off')->default(false);
            $table->foreignId('mentor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('signed_off_at')->nullable();
            $table->text('mentor_feedback')->nullable();
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            $table->timestamps();
            
            $table->unique(['application_id', 'week_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_logs');
    }
};
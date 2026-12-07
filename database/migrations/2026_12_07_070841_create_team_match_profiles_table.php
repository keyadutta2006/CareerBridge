<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_match_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->json('personality_traits');
            $table->json('work_preferences');
            $table->json('values');
            $table->json('communication_style');
            $table->json('team_role_preferences');
            $table->text('bio')->nullable();
            $table->decimal('compatibility_score', 5, 2)->nullable();
            $table->foreignId('matched_with')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('matched_at')->nullable();
            $table->enum('status', ['pending', 'matched', 'declined'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_match_profiles');
    }
};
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
        Schema::create('opportunities', function (Blueprint $table) {
    $table->id();
    $table->enum('type', ['Internship', 'Placement']);
    $table->string('title');
    $table->string('company');
    $table->string('location');
    $table->decimal('min_cgpa', 3, 1);
    $table->string('year_requirement')->nullable();
    $table->date('last_date');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};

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
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn([
                'diet_type',
                'difficulty_level',
                'cuisine_type',
                'meal_goal',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->string('cuisine_type')->nullable();
            $table->enum('diet_type', ['Low-Carb', 'Keto', 'Vegan', 'Vegetarian', 'High-Protein', 'Paleo', 'Mediterranean', 'Gluten-Free'])->default('Vegetarian');
            $table->enum('difficulty_level', ['Easy', 'Medium', 'Hard'])->default('Easy');
            $table->enum('meal_goal', ['Weight Loss', 'Muscle Gain', 'Balanced Diet', 'Maintenance', 'Energy Boost'])->default('Balanced Diet');
        });
    }
};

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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('meal_category_id')->constrained()->onDelete('cascade');
            $table->string('cuisine_type')->nullable();
            $table->text('description')->nullable();
            $table->integer('calories')->nullable()->comment('Calories per serving');
            $table->string('serving_size')->nullable()->comment('e.g., 1 cup, 200g, 2 pieces');
            $table->enum('diet_type', ['Low-Carb', 'Keto', 'Vegan', 'Vegetarian', 'High-Protein', 'Paleo', 'Mediterranean', 'Gluten-Free'])->default('Vegetarian');
            $table->enum('difficulty_level', ['Easy', 'Medium', 'Hard'])->default('Easy');
            $table->enum('meal_goal', ['Weight Loss', 'Muscle Gain', 'Balanced Diet', 'Maintenance', 'Energy Boost'])->default('Balanced Diet');
            $table->json('tags')->nullable()->comment('Quick, Kids-friendly, High-fiber, Diabetic-friendly, etc.');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};

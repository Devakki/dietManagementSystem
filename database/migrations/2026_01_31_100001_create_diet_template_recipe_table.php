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
        Schema::create('diet_template_recipe', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diet_template_id')->constrained()->onDelete('cascade');
            $table->foreignId('recipe_id')->constrained()->onDelete('cascade');
            $table->foreignId('meal_category_id')->constrained()->onDelete('cascade');
            $table->integer('custom_calories')->nullable()->comment('Custom calories override');
            $table->integer('sort_order')->default(0)->comment('Order within template');
            $table->boolean('is_alternate')->default(false)->comment('Whether this is an alternate recipe');
            $table->text('custom_description')->nullable()->comment('Custom description override');
            $table->text('notes')->nullable()->comment('Meal-specific notes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diet_template_recipe');
    }
};

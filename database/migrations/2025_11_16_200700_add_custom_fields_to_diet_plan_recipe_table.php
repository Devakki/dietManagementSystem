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
        Schema::table('diet_plan_recipe', function (Blueprint $table) {
            $table->integer('custom_calories')->nullable()->after('meal_category_id')->comment('Custom calories override for this meal');
            $table->boolean('is_alternate')->default(false)->after('sort_order')->comment('Whether this is an alternate recipe option');
            $table->text('custom_description')->nullable()->after('is_alternate')->comment('Custom description for this recipe in this plan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('diet_plan_recipe', function (Blueprint $table) {
            $table->dropColumn(['custom_calories', 'is_alternate', 'custom_description']);
        });
    }
};

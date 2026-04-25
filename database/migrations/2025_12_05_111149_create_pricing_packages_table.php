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
        Schema::create('pricing_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Single Consultation"
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2); // Price in INR
            $table->string('duration')->nullable(); // e.g., "1 month", "3 months"
            $table->json('features')->nullable(); // Array of features/benefits
            $table->boolean('is_popular')->default(false); // Highlight as "Most Popular"
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_packages');
    }
};

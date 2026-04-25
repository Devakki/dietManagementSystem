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
        Schema::create('about_doctor', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->text('description');
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->string('image')->nullable();
            $table->json('qualifications')->nullable();
            $table->json('expertise')->nullable();
            $table->integer('years_experience')->nullable();
            $table->integer('clients_served')->nullable();
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->integer('total_reviews')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_doctor');
    }
};

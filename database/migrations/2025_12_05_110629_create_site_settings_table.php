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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            
            // Contact Information
            $table->string('whatsapp_number')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('working_hours')->nullable();
            
            // Social Media
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('linkedin_url')->nullable();
            
            // Analytics & Tracking
            $table->string('google_analytics_id')->nullable();
            $table->string('meta_pixel_id')->nullable();
            
            // WhatsApp Settings
            $table->text('whatsapp_message_template')->nullable();
            $table->boolean('show_whatsapp_button')->default(true);
            
            // Feature Toggles
            $table->boolean('enable_booking')->default(true);
            $table->boolean('enable_lead_magnets')->default(true);
            $table->boolean('show_popup')->default(true);
            $table->integer('popup_delay_seconds')->default(30);
            
            // Statistics
            $table->integer('total_clients')->default(500);
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->integer('total_reviews')->default(91);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};

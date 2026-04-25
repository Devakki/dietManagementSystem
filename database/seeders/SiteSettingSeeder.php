<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\SiteSetting::updateOrCreate(
            ['id' => 1], // Singleton pattern - only one settings record
            [
                // Contact Information
                'whatsapp_number' => '919023693794',
                'phone_number' => '090236 93794',
                'email' => 'dt.zalakvaghasia@gmail.com',
                'address' => '1st floor, Endocare, Kansagara Hospital Building, Astron Chowk, Sardarnagar, Rajkot, Gujarat 360001',
                'working_hours' => 'Monday - Saturday: 10:30 AM onwards',
                
                // Social Media
                'facebook_url' => 'https://www.facebook.com/dtzalakvaghasia',
                'instagram_url' => 'https://www.instagram.com/dt.zalakvaghasia',
                'youtube_url' => null,
                'linkedin_url' => null,
                
                // Analytics & Tracking
                'google_analytics_id' => 'G-PPEWZJVX4S',
                'meta_pixel_id' => null,
                
                // WhatsApp Settings
                'whatsapp_message_template' => 'Hello! I would like to book a consultation with Dt. Zalak Vaghasia.',
                'show_whatsapp_button' => true,
                
                // Feature Toggles
                'enable_booking' => true,
                'enable_lead_magnets' => true,
                'show_popup' => false,
                'popup_delay_seconds' => 30,
                
                // Statistics
                'total_clients' => 500,
                'rating' => 5.0,
                'total_reviews' => 91,
            ]
        );
    }
}

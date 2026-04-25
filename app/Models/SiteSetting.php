<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'whatsapp_number',
        'phone_number',
        'email',
        'address',
        'working_hours',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'linkedin_url',
        'google_analytics_id',
        'meta_pixel_id',
        'whatsapp_message_template',
        'show_whatsapp_button',
        'enable_booking',
        'enable_lead_magnets',
        'show_popup',
        'popup_delay_seconds',
        'total_clients',
        'rating',
        'total_reviews',
    ];

    protected $casts = [
        'show_whatsapp_button' => 'boolean',
        'enable_booking' => 'boolean',
        'enable_lead_magnets' => 'boolean',
        'show_popup' => 'boolean',
        'popup_delay_seconds' => 'integer',
        'total_clients' => 'integer',
        'rating' => 'decimal:1',
        'total_reviews' => 'integer',
    ];

    /**
     * Get the site settings (singleton pattern)
     */
    public static function get()
    {
        return static::firstOrCreate([]);
    }
}

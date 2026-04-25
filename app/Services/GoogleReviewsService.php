<?php

namespace App\Services;

use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleReviewsService
{
    protected $apiKey;
    protected $placeId;

    public function __construct()
    {
        $this->apiKey = config('services.google.places_api_key');
        $this->placeId = config('services.google.place_id');
    }

    public function fetchAndSyncReviews()
    {
        if (!$this->apiKey || !$this->placeId) {
            Log::warning('Google Places API keys are missing.');
            return [];
        }

        try {
            $response = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $this->placeId,
                'fields' => 'reviews,rating,user_ratings_total',
                'key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $result = $response->json('result');
                $reviews = $result['reviews'] ?? [];

                foreach ($reviews as $reviewData) {
                    Review::updateOrCreate(
                        [
                            'author_name' => $reviewData['author_name'],
                            'time' => Carbon::createFromTimestamp($reviewData['time']),
                        ],
                        [
                            'author_url' => $reviewData['author_url'] ?? null,
                            'profile_photo_url' => $reviewData['profile_photo_url'] ?? null,
                            'rating' => $reviewData['rating'],
                            'text' => $reviewData['text'],
                            'relative_time_description' => $reviewData['relative_time_description'],
                            'source' => 'google',
                            'is_active' => true,
                        ]
                    );
                }

                return Review::active()->latest('time')->get();
            }

            Log::error('Google Places API Error: ' . $response->body());
            return [];
        } catch (\Exception $e) {
            Log::error('Google Reviews Service Exception: ' . $e->getMessage());
            return [];
        }
    }
}

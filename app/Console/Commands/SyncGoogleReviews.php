<?php

namespace App\Console\Commands;

use App\Services\GoogleReviewsService;
use Illuminate\Console\Command;

class SyncGoogleReviews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reviews:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch and sync Google Reviews to the database';

    /**
     * Execute the console command.
     */
    public function handle(GoogleReviewsService $service)
    {
        $this->info('Syncing Google Reviews...');
        
        $reviews = $service->fetchAndSyncReviews();

        if (count($reviews) > 0) {
            $this->info('Successfully synced ' . count($reviews) . ' reviews.');
        } else {
            $this->warn('No reviews synced. Check logs for details.');
        }
    }
}

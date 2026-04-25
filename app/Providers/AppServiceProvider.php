<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Post;
use App\Observers\PostObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Set custom public path
        $this->app->bind('path.public', function() {
            return '/home/diet.larkinfoway.com/public_html';
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            $siteSetting = \App\Models\SiteSetting::get();
            \Illuminate\Support\Facades\View::share('siteSetting', $siteSetting);
        } catch (\Exception $e) {
            // Handle migration edge case where table doesn't exist yet
        }
    }
}

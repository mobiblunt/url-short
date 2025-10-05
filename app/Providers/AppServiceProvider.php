<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\UrlShortenerInterface;
use App\Services\UrlShortenerService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UrlShortenerInterface::class, UrlShortenerService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

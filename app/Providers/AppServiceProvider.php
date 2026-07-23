<?php

namespace App\Providers;

use GuzzleHttp\Client;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use OpenAI\Laravel\Facades\OpenAI;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Fix SSL certificate issue on local Windows development
        if (app()->environment('local')) {
            $this->app->extend('openai', function () {
                return \OpenAI::factory()
                    ->withApiKey(config('openai.api_key'))
                    ->withOrganization(config('openai.organization'))
                    ->withHttpClient(new Client([
                        'verify' => 'C:\\cacert.pem',
                    ]))
                    ->make();
            });
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useTailwind();
    }
} 
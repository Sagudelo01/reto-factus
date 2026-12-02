<?php

namespace App\Providers;

use App\Services\FactusClient;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(FactusClient::class, function (): FactusClient {
            $config = config('services.factus');

            return new FactusClient(
                rtrim((string) $config['base_url'], '/'),
                (string) $config['client_id'],
                (string) $config['client_secret'],
                (string) $config['username'],
                (string) $config['password'],
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}

<?php

namespace PayLuy\Khqr;

use Illuminate\Support\ServiceProvider;

class PayLuyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/payluy.php', 'payluy');

        $this->app->singleton('payluy', function ($app) {
            $config = $app['config']['payluy'] ?? [];

            return new PayLuyClient(
                $config['api_key'] ?? '',
                $config['base_url'] ?? 'https://api.payluy.sbs',
                (int) ($config['timeout'] ?? 15)
            );
        });

        $this->app->alias('payluy', PayLuyClient::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/payluy.php' => config_path('payluy.php'),
            ], 'payluy-config');
        }
    }
}

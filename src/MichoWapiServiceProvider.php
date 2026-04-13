<?php

namespace MichoTech\WApi;

use Illuminate\Support\ServiceProvider;

class MichoWapiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/michowapi.php',
            'michowapi'
        );

        $this->app->singleton(MichoWapi::class, function () {
            return new MichoWapi(
                baseUrl:      config('michowapi.base_url'),
                apiKey:       config('michowapi.api_key'),
                timeout:      config('michowapi.timeout'),
                mediaTimeout: config('michowapi.media_timeout'),
            );
        });

        $this->app->alias(MichoWapi::class, 'michowapi');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/michowapi.php' => config_path('michowapi.php'),
            ], 'michowapi-config');
        }
    }
}

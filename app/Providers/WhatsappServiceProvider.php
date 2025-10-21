<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Service\WhatsappService;

class WhatsAppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(WhatsappService::class, function ($app) {
            return new WhatsappService(
                serverUrl: config('whatsapp.server_url'),
                instance: config('whatsapp.instance'),
                apiKey: config('whatsapp.api_key'),
            );
        });
    }

    public function boot(): void {}
}

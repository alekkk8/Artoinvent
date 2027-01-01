<?php

namespace App\Providers;

use App\View\Components\WhatsAppLink;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::component('whatsapp-link', WhatsAppLink::class);

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}

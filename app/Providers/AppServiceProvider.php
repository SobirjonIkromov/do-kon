<?php

namespace App\Providers;

use App\Models\Message;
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
    public function boot()
{
    if (env('APP_ENV')!==('local')) {
        URL::forceScheme('https');
    }
    view()->composer('*', function ($view) {
        $newMessagesCount = Message::where('is_replied', false)->count();
        $view->with('newMessagesCount', $newMessagesCount);
    });
}
}

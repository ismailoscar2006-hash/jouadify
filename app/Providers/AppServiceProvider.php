<?php

namespace App\Providers;

use App\Models\Flow;
use App\Observers\FlowObserver;
use Carbon\Carbon;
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
        Flow::observe(FlowObserver::class);

        Carbon::setLocale(config('app.locale'));
    }
}

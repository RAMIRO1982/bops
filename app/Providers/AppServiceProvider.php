<?php

namespace App\Providers;

use App\Models\Coverage;
use App\Models\Segment;
use Illuminate\Database\Eloquent\Model;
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
        if (config('app.env') === 'local') {
            //            Model::preventLazyLoading();
        }

        $this->app->singleton('coverages', function ($app) {
            return Coverage::getAllSortedForFilter();
        });

        $this->app->singleton('segments', function ($app) {
            return Segment::orderBy('name')->get();
        });
    }
}

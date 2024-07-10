<?php

namespace App\Providers;

use App\Models\Coverage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;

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
        if(config('app.env') === 'local') {
            Model::preventLazyLoading();
        }

        $coverages = Coverage::getAllSortedForFilter();

        // En lugar de compartirlo aquí, solo configuramos la consulta
        view()->composer('*', function ($view) use ($coverages) {
            $view->with('coverages', $coverages);
        });
    }
}

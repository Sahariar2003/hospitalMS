<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Share settings with all views - cache them to avoid database queries on every render
        view()->composer('*', function ($view) {
            try {
                // Get settings from cache or database
                $settings = cache()->remember('app_settings', 3600, function () {
                    return \App\Models\Setting::pluck('value', 'key')->toArray();
                });
            } catch (\Exception $e) {
                // If settings table doesn't exist or is empty, use empty array
                $settings = [];
            }

            $view->with('settings', $settings);
        });
    }
}

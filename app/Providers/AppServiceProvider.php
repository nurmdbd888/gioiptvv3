<?php

namespace App\Providers;

use App\Support\Settings;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Paginator::defaultView('vendor.pagination.dark');
        Paginator::defaultSimpleView('vendor.pagination.dark');

        // Share site settings with every view as $site (array).
        View::composer('*', function ($view) {
            $view->with('site', Settings::all());
        });
    }
}
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;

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
        Paginator::useBootstrap();

        // Set locale from authenticated user's preference or session
        try {
            if (Auth::check() && Auth::user()->language) {
                App::setLocale(Auth::user()->language);
            } elseif (session()->has('locale')) {
                App::setLocale(session('locale'));
            }
        } catch (\Throwable $e) {
            // Don't break requests if anything goes wrong
        }
    }
}

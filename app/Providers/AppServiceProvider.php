<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        
        // View::composer(['dashboard', 'home'], function ($view) {     // (multiple view files)
        // View::composer('dashboard', function ($view) {               // (single view file)
        // Registering a closure-based view composer for multiple views
        View::composer(['frontend.layouts.partials.cart_mini'], function ($view) {
            $cart = session()->get('cart', []);
            $view->with('cart', $cart);
        });

    }
}

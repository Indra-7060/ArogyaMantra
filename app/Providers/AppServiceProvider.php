<?php

namespace App\Providers;

use App\Services\CartService;
use App\Support\RetryingMySqlConnector;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(CartService::class);
        $this->app->singleton('db.connector.mysql', RetryingMySqlConnector::class);
    }

    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        RateLimiter::for('forms', fn (Request $r) => Limit::perMinute(6)->by($r->ip()));
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(5)->by(strtolower((string) $r->input('email')).'|'.$r->ip()));
        RateLimiter::for('cart', fn (Request $r) => Limit::perMinute(60)->by($r->session()->getId() ?: $r->ip()));
        RateLimiter::for('checkout', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));
        RateLimiter::for('payment', fn (Request $r) => Limit::perMinute(30)->by($r->ip()));

        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', app(CartService::class)->count());
        });
    }
}

<?php

namespace App\Providers;

use App\Repositories\Contracts\RazorpayPaymentRepositoryInterface;
use App\Repositories\Eloquent\EloquentRazorpayPaymentRepository;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
          $this->app->bind(
            RazorpayPaymentRepositoryInterface::class,
            EloquentRazorpayPaymentRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

    }
}

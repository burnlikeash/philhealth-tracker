<?php

namespace App\Providers;

use App\Models\Claim;
use App\Observers\ClaimObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Claim::observe(ClaimObserver::class);
    }
}
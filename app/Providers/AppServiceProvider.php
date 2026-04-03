<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Mechanisms\FrontendAssets\FrontendAssets;
use Livewire\Mechanisms\HandleRequests\HandleRequests;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $prefix = '/sangouma-buisness/public';

        app(FrontendAssets::class)->setScriptRoute(function ($handle) use ($prefix) {
            return config('app.debug')
                ? Route::get("{$prefix}/livewire/livewire.js", $handle)
                : Route::get("{$prefix}/livewire/livewire.min.js", $handle);
        });

        app(HandleRequests::class)->setUpdateRoute(function ($handle) use ($prefix) {
            return Route::post("{$prefix}/livewire/update", $handle)->middleware('web');
        });
    }
}

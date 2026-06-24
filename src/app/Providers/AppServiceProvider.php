<?php

namespace App\Providers;

use App\Contracts\Services\ContractServiceInterface;
use App\Contracts\Services\DeviceTypeServiceInterface;
use App\Services\ContractService;
use App\Services\DeviceTypeService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ContractServiceInterface::class, ContractService::class);
        $this->app->bind(DeviceTypeServiceInterface::class, DeviceTypeService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

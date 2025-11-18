<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
        'App\Models\Vehicle' => 'App\Policies\VehiclePolicy',
        'App\Models\Shipment' => 'App\Policies\ShipmentPolicy',
    ];  

    public function boot(): void
    {
        //
    }
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

   
}

<?php

namespace App\Providers;

use App\Services\Delivery\Delivery;
use App\Services\Delivery\v1\DeliveryClient\DeliveryClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton( Delivery::class, function ( $app ) {

            $baseUri    = config( 'services.delivery.base_uri' );
            $key        = config( 'services.delivery.key' );
            $services   = config( 'services.delivery.services' );

            return new Delivery( new DeliveryClient( $baseUri, $key ), $services );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

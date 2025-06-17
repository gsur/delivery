<?php

    \Illuminate\Support\Facades\Route::group( [ 'prefix' => 'delivery' ], function () {

        \Illuminate\Support\Facades\Route::get( 'calculate', [ \App\Http\Controllers\DeliveryController::class, 'calculate' ] )
            ->name('delivery.calculate');
    });

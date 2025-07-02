<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateDelivery;
use App\Services\Delivery\Delivery;
use App\Services\Delivery\DeliveryRequestAdapter;
use Illuminate\Support\Facades\Cache;

class DeliveryController extends Controller
{

    public function calculate( CalculateDelivery $request, Delivery $delivery) {

        $deliveryRequestAdapter = new DeliveryRequestAdapter(

            to: $request->input( 'to' ),
            weight: $request->input( 'weight' ),
            service: $request->input( 'service' ),
            dimensions: $request->input( 'dimensions' ),
            count: $request->input( 'count', 1 ),
            price: $request->input( 'price' ),
            payment: $request->input( 'payment' ),
            offers: $request->input( 'offers' ),
            address: $request->input( 'address' ),
            cache: false,
//            from: env( 'DELIVERY_FROM', '' ),
        debug: true
        );

        $cacheKey = md5( base64_encode( serialize( $deliveryRequestAdapter->toArray() ) ) );

//        if ( $request->input( 'force' ) ) {

            Cache::forget( $cacheKey );
//        }

        $response = Cache::get( $cacheKey );

        if ( $response ) {

            $response = unserialize( base64_decode( $response ) );
        } else {

            $response = $delivery->getDeliveryContent( $deliveryRequestAdapter );

            Cache::put( $cacheKey, base64_encode( serialize( $response ) ), 60 * 60 * 24 ); // Кэшируем на 24 часа
        }

        return response()->json( $response )
                ->header( 'Content-Type', 'application/json' )
            ->header( 'Access-Control-Allow-Origin', '*' );
    }
}

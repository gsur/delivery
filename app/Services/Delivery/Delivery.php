<?php

namespace App\Services\Delivery;

use App\Services\Delivery\v1\DeliveryClient\DeliveryClient;

class Delivery
{

    protected \App\Services\Delivery\v1\DeliveryClient\DeliveryClient $deliveryClient;
    protected array $services = [];

    function __construct( DeliveryClient $deliveryClient, array $services = [] )
    {
        $this->deliveryClient = $deliveryClient;
        $this->services = $services;
    }

    public function getDeliveryContent( DeliveryRequestAdapter $deliveryRequestAdapter ) : array {

        $deliveryServiceResponse = [];

        foreach ( $this->services as $serviceCode => $serviceName ) {

            try {
                $response = $this->deliveryClient->calculateRequest( $deliveryRequestAdapter, $serviceCode );

                $deliveryServiceResponse[ $serviceCode ] = [

                    'service' => $serviceName,
                    'result' => $response,
                ];

            } catch ( \Exception $e ) {

                $deliveryServiceResponse[ $serviceCode ] = [

                    'service' => $serviceName,
                    'result' => $e->getMessage(),
                ];

                continue;
            }
        }

        return $deliveryServiceResponse;
    }

}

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

    /**
     * Получаем список доступных услуг доставки и их стоимость по каждому сервису, указанному в настройках.
     *
     * @param DeliveryRequestAdapter $deliveryRequestAdapter
     * @return array
     */
    public function getDeliveryContent( DeliveryRequestAdapter $deliveryRequestAdapter ) : array {

        $deliveryServiceResponse = [];

        foreach ( $this->services as $serviceCode => $serviceName ) {

            try {
                $response = $this->deliveryClient->calculateRequest( $deliveryRequestAdapter, $serviceCode );

                $deliveryServiceResponse[ $serviceCode ] = [

                    'service' => $serviceName,
                    'result' => $response,
                    'image' => isset( $response[ 'terminals' ] ) ?
                                    ( isset( $response[ 'terminals' ][ 0 ] ) ?
                                        ( $response[ 'terminals' ][ 0 ][ 'image' ] ?? null ) :
                                    null ) :
                                null,
                ];

            } catch ( \Exception $e ) {

                $deliveryServiceResponse[ $serviceCode ] = [

                    'service' => $serviceName,
                    'result' => $e->getMessage(),
                    'image' => null,
                ];

                continue;
            }
        }

        return $deliveryServiceResponse;
    }

}

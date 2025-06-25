<?php

namespace App\Services\Delivery\v1\DeliveryClient;

use App\Services\Delivery\DeliveryRequestAdapter;

class DeliveryClient
{
    protected \GuzzleHttp\Client $client;

    protected string $key;

    public function __construct( string $baseUri, string $key )
    {
        $this->client = new \GuzzleHttp\Client( [

            'base_uri' => $baseUri,
            'timeout'  => 30.0,
        ] );

        $this->key = $key;
    }

    /**
     * https://eshoplogistic.ru/developers/documentation/api/methods/delivery-calculation.html
     * Отправляем запрос на расчёт стоимости доставки.
     *
     * @param DeliveryRequestAdapter $deliveryRequestAdapter
     * @return array|string
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function calculateRequest(DeliveryRequestAdapter $deliveryRequestAdapter ) : array|string
    {

        try {

            $deliveryServiceResponse = $this->client->request('POST', '/delivery/calculation', [

                'form_params' => array_merge(
                    [
                        'key' => $this->key,
                    ],
                    $deliveryRequestAdapter->toArray() ),
            ] );
        } catch (\Exception $e) {

            throw new \Exception('Error while sending delivery request: ' . $e->getMessage() );
        }

        $deliveryServiceResponse = json_decode( $deliveryServiceResponse->getBody()->getContents(), true);

        return $deliveryServiceResponse['http_status'] !== 200 ?
            $deliveryServiceResponse['http_status_message'] :
            $deliveryServiceResponse['data'];
    }

}

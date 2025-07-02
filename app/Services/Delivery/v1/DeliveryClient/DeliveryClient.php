<?php

namespace App\Services\Delivery\v1\DeliveryClient;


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
     * @param array $params
     * @return array|string
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function calculateRequest( array $params ) : array|string
    {

        try {

            $deliveryServiceResponse = $this->client->request('POST', '/delivery/calculation', [

                'form_params' => array_merge( $params, [

                        'key' => $this->key,
                    ] ),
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

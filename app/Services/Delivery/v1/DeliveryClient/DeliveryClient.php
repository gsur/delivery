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
            'timeout'  => 2.0,
        ] );

        $this->key = $key;
    }

    /**
     * @param string|int $to
     * @param string|int $weight
     * @param string $service
     * @param int $count
     * @param int|float|null $price
     * @param string|null $dimensions
     * @param string|null $payment
     * @param array $offers
     * @param string|null $address
     * @param bool $cache
     * @param int $allComments
     * @param string $from
     * @param bool $alltariffs
     * @param array $additionally
     * @param array $package
     * @param bool $terminas
     * @param bool $debug
     * @return array
     * @throws \Exception
     */
    public function calculateRequest(DeliveryRequestAdapter $deliveryRequestAdapter, string $service) : array|string
    {

        try {
            //https://eshoplogistic.ru/developers/documentation/api/methods/delivery-calculation.html
            $deliveryServiceResponse = $this->client->request('POST', '/delivery/calculation', [

                'form_params' => array_merge(
                    [
                        'key' => $this->key,
                        'service' => $service,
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

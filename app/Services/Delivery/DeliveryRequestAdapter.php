<?php

namespace App\Services\Delivery;

class DeliveryRequestAdapter
{
    /**
     * DeliveryRequestAdapter constructor.
     *
     * @param string|int $to
     * @param string|int $weight
     * @param string $service
     * @param int $count
     * @param int|float|null $price
     * @param string|null $dimensions
     * @param string|null $payment
     * @param array|null $offers
     * @param string|null $address
     * @param bool $cache
     * @param int $allComments
     * @param string|null $from
     * @param bool $alltariffs
     * @param array $additionally
     * @param array $package
     * @param bool $terminas
     * @param bool $debug
     */

    protected string|int $to;
    protected string|int $weight;

    protected string $service;

    protected int $count;
    protected int|float|null $price;
    protected ?string $dimensions;
    protected ?string $payment;
    protected bool|string|null $offers;
    protected ?string $address;
    protected int $cache;
    protected int $allComments;

    protected ?string $from;
    protected int $alltariffs;
    protected bool|string|null $additionally;
    protected string $package;
    protected int $terminas;
    protected int $debug;


    function __construct(
        string|int $to,
        string|int $weight,
        string $service,
        int $count = 1,
        int|float|null $price = null,
        ?string $dimensions = null,
        ?string $payment = null,
        ?array $offers = null,
        ?string $address = null,
        bool $cache = true,
        int $allComments = 1,

        ?string $from = null,
        bool $alltariffs = false,
        array $additionally = [],
        array $package = [],
        bool $terminas = true,
        bool $debug = false
    ) {
        $this->to = $to;
        $this->weight = $weight;
        $this->service = $service;
        $this->count = $count;
        $this->price = $price;
        $this->dimensions = $dimensions;
        $this->payment = $payment;
        $this->offers = is_array( $offers ) ? json_encode( $offers ) : null;
        $this->address = $address;
        $this->cache = $cache ? 1 : 0;
        $this->allComments = $allComments === 2 ? 2 : 1;
        $this->from = $from;
        $this->alltariffs = $alltariffs ? 1 : 0;
        $this->additionally = json_encode( $additionally );
        $this->package = implode( ',', $package );
        $this->terminas = $terminas ? 1 : 0;
        $this->debug = $debug ? 1 : 0;
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }

    public function __get($name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }

        throw new \Exception("Property {$name} does not exist in " . __CLASS__);
    }
}

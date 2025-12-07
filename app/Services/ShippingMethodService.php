<?php

declare(strict_types=1);

namespace App\Services;

use App\Contract\ShippingDriverInterface;
use App\Data\CartData;
use App\Data\RegionData;
use App\Data\ShippingData;
use App\Drivers\Shipping\APIKurirShippingDriver;
use App\Drivers\Shipping\OfflineShippingDriver;
use App\Drivers\Shipping\RajaOngkirShippingDriver;
use Spatie\LaravelData\DataCollection;

class ShippingMethodService
{
    /** @var array<class-string<ShippingDriverInterface>> */
    protected array $drivers = [
        RajaOngkirShippingDriver::class,
        APIKurirShippingDriver::class,
        OfflineShippingDriver::class,
    ];

    public function getShippingMethods(
        RegionData $origin,
        int $destinationDistrictId,
        RegionData $destination,
        CartData $cart
    ): DataCollection {
        $shippingOptions = collect();

        foreach ($this->drivers as $driverClass) {
            /** @var ShippingDriverInterface $driver */
            $driver = app($driverClass);

            if ($driver instanceof RajaOngkirShippingDriver) {
                // Special handling for RajaOngkir to use bulk calculation
                $rates = $driver->getRates($origin, $destinationDistrictId, $destination, $cart);
                $shippingOptions->push(...$rates);
                continue;
            }

            // Standard handling for other drivers
            $services = $driver->getServices();

            foreach ($services as $service) {
                $rate = $driver->getRate($origin, $destination, $cart, $service);
                
                if ($rate) {
                    $shippingOptions->push($rate);
                }
            }
        }

        return ShippingData::collect($shippingOptions, DataCollection::class);
    }
}
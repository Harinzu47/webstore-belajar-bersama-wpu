<?php

declare(strict_types=1);

namespace App\Drivers\Shipping;

use App\Contract\ShippingDriverInterface;
use App\Data\CartData;
use App\Data\RegionData;
use App\Data\ShippingData;
use App\Data\ShippingServiceData;
use App\Services\RajaOngkirService;
use Spatie\LaravelData\DataCollection;

class RajaOngkirShippingDriver implements ShippingDriverInterface
{
    public readonly string $driver;

    public function __construct(protected RajaOngkirService $rajaOngkirService)
    {
        $this->driver = 'rajaongkir';
    }

    /** @return DataCollection<ShippingServiceData> */
    public function getServices(): DataCollection
    {
        // Anda bisa memindahkan ini ke config/shipping.php agar lebih dinamis
        $couriers = [
            'jne' => 'JNE',
            'sicepat' => 'SiCepat Express',
            'jnt' => 'J&T Express',
        ];

        $services = collect($couriers)->map(fn ($name, $code) => [
            'driver' => $this->driver,
            'code' => $code, // kode kurir untuk API
            'courier' => $name, // nama untuk ditampilkan
            'service' => 'All Services', // placeholder
        ]);

        // PERBAIKAN: Tambahkan parameter kedua DataCollection::class
        return ShippingServiceData::collect($services, DataCollection::class);
    }

    public function getRate(
        RegionData $origin,
        RegionData $destination,
        CartData $cart,
        ShippingServiceData $shipping_service
    ): ?ShippingData {
        // Karena RajaOngkir bisa menghitung semua service dalam 1 call,
        // kita akan mengabaikan pemanggilan per service dan akan mengelola
        // kalkulasi ongkir langsung di Livewire component agar lebih efisien.
        // Method ini kita biarkan return null agar tidak dieksekusi dalam loop
        // di ShippingMethodService.
        return null;
    }

    /**
     * Method baru yang lebih efisien, khusus untuk RajaOngkir.
     * @return DataCollection<ShippingData>
     */
    public function getRates(RegionData $origin, int $destinationDistrictId, RegionData $destinationDetails, CartData $cart): DataCollection
    {
        // Ambil semua kode kurir yang aktif
        $courierCodes = $this->getServices()->toCollection()->pluck('code')->join(':');

        return $this->rajaOngkirService->calculateCost(
            originDistrictId: (int) $origin->code,
            destinationDistrictId: $destinationDistrictId,
            weight: $cart->total_weight,
            courierCode: $courierCodes,
            originDetails: $origin->toArray(), // BENAR: Diubah menjadi array
            destinationDetails: $destinationDetails->toArray() // BENAR: Diubah menjadi array
        );
    }
}
<?php

declare(strict_types=1);

namespace App\Drivers\Shipping;

use App\Data\CartData;
use App\Data\RegionData;
use App\Data\ShippingData;
use App\Data\ShippingServiceData;
use Spatie\LaravelData\DataCollection;
use App\Contract\ShippingDriverInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Client\RequestException; // <-- Tambahkan ini

class APIKurirShippingDriver implements ShippingDriverInterface
{

    public readonly string $driver;

    public function __construct()
    {
        $this->driver = 'apikurir';
    }

    /** @return DataCollection<ShippingServiceData> */
    public function getServices(): DataCollection
    {
        return ShippingServiceData::collect([
            [
                'driver' => $this->driver,
                'code' => 'jne-regular',
                'courier' => 'JNE',
                'service' => 'Reguler'
            ],
            [
                'driver' => $this->driver,
                'code' => 'jne-same-day',
                'courier' => 'JNE',
                'service' => 'Same day'
            ],
            [
                'driver' => $this->driver,
                'code' => 'ninja-express-regular',
                'courier' => 'Ninja Xpress',
                'service' => 'Regular'
            ],

        ], DataCollection::class);
    }


public function getRate(
    RegionData $origin,
    RegionData $destination,
    CartData $cart,
    ShippingServiceData $shipping_service
): ?ShippingData {
    // 1. Membuat cache key yang unik berdasarkan parameter.
    // Ini memastikan bahwa setiap kombinasi asal, tujuan, berat, dan layanan
    // memiliki cache-nya sendiri.
    $cacheKey = 'shipping_rate:' . md5(
        $origin->code . $destination->code . $cart->total_weight . $shipping_service->courier . $shipping_service->service
    );

    // 2. Menggunakan Cache::remember().
    // Laravel akan mencari data di cache dengan key ini.
    // Jika ada, langsung kembalikan. Jika tidak, jalankan kode di dalam closure,
    // simpan hasilnya di cache selama 1 jam (3600 detik), lalu kembalikan.
    return Cache::remember($cacheKey, 3600, function () use ($origin, $destination, $cart, $shipping_service) {
        try {
            // 3. Menambahkan timeout pada HTTP Client.
            // Jika API tidak merespons dalam 15 detik, Guzzle akan berhenti
            // dan melempar exception, mencegah error max_execution_time.
            $response = Http::timeout(15) // <-- PENTING: Tambahkan timeout di sini
                ->withBasicAuth(
                    config('shipping.api_kurir.username'),
                    config('shipping.api_kurir.password')
                )->post('https://sandbox.apikurir.id/shipments/v1/open-api/rates', [
                    'isuseInsurance' => true,
                    'isPickup' => true,
                    'isCod' => false,
                    'weight' => $cart->total_weight,
                    'packagePrice' => $cart->total,
                    'origin' => [
                        'postalCode' => $origin->postal_code,
                    ],
                    'destination' => [
                        'postalCode' => $destination->postal_code,
                    ],
                    'logistics' => [$shipping_service->courier],
                    'services' => [$shipping_service->service]
                ]);

            // Memastikan response sukses sebelum melanjutkan
            $response->throw();

            $data = $response->collect('data')->flatten(1)->values()->first();

            if (empty($data)) {
                return null;
            }

            $est = data_get($data, 'minDuration') . ' - ' . data_get($data, 'maxDuration') . ' ' . data_get($data, 'durationType');

            return new ShippingData(
                $this->driver,
                $shipping_service->courier,
                $shipping_service->service,
                $est,
                data_get($data, 'price'),
                data_get($data, 'weight'),
                $origin,
                $destination,
                data_get($data, 'logoUrl'),
            );
        } catch (RequestException $e) {
            // 4. Menangani error jika API gagal (timeout, server error, dll).
            // Kita bisa log errornya untuk debugging dan mengembalikan null
            // agar aplikasi tidak crash.
            report($e); // Melaporkan error ke log Laravel

            return null; // Mengembalikan null jika API gagal
        }
    });
}

}

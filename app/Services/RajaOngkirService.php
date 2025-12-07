<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\CityData;
use App\Data\DistrictData;
use App\Data\ProvinceData;
use App\Data\RegionData;
use App\Data\ShippingData;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Spatie\LaravelData\DataCollection;

class RajaOngkirService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('shipping.rajaongkir.api_key');
        $this->baseUrl = config('shipping.rajaongkir.base_url');
    }

    private function makeRequest(string $method, string $endpoint, array $options = []): \Illuminate\Http\Client\Response
    {
        $request = Http::timeout(15)->withHeaders(['key' => $this->apiKey]);

        if (strtolower($method) === 'post') {
            $request->asForm();
        }

        return $request->{$method}($this->baseUrl . $endpoint, $options);
    }

    /** @return DataCollection<ProvinceData> */
    public function getProvinces(): DataCollection
    {
        $provincesArray = Cache::remember('rajaongkir_provinces', now()->addDay(), function () {
            try {
                $response = $this->makeRequest('get', '/destination/province');
                $response->throw();
                return $response->json('data', []);
            } catch (RequestException $e) {
                report($e);
                return [];
            }
        });

        // Ensure we always return a DataCollection
        return ProvinceData::collect($provincesArray, DataCollection::class);
    }

    /** @return DataCollection<CityData> */
    public function getCities(int $provinceId): DataCollection
    {
        $citiesArray = Cache::remember("rajaongkir_cities_{$provinceId}", now()->addDay(), function () use ($provinceId) {
            try {
                $response = $this->makeRequest('get', "/destination/city/{$provinceId}");
                $response->throw();
                return $response->json('data', []);
            } catch (RequestException $e) {
                report($e);
                return [];
            }
        });

        return CityData::collect($citiesArray, DataCollection::class);
    }

    /** @return DataCollection<DistrictData> */
    public function getDistricts(int $cityId): DataCollection
    {
        $districtsArray = Cache::remember("rajaongkir_districts_{$cityId}", now()->addDay(), function () use ($cityId) {
            try {
                $response = $this->makeRequest('get', "/destination/district/{$cityId}");
                $response->throw();
                return $response->json('data', []);
            } catch (RequestException $e) {
                report($e);
                return [];
            }
        });

        return DistrictData::collect($districtsArray, DataCollection::class);
    }
    
    /** @return DataCollection<ShippingData> */
    public function calculateCost(int $originDistrictId, int $destinationDistrictId, int $weight, string $courierCode, array $originDetails, array $destinationDetails): DataCollection
    {
        $payload = [
            'origin' => $originDistrictId,
            'destination' => $destinationDistrictId,
            'weight' => $weight,
            'courier' => $courierCode,
        ];

        try {
            $response = $this->makeRequest('post', '/calculate/district/domestic-cost', $payload);
            $response->throw();
            
            $rates = $response->json('data');
            
            $shippingOptions = collect($rates)->map(fn ($rate) => new ShippingData(
                driver: 'rajaongkir',
                courier: $rate['name'],
                service: $rate['service'],
                estimated_delivery: $rate['etd'],
                weight: $weight,
                cost: (float) $rate['cost'],
                origin: RegionData::from(Arr::except($originDetails, 'label')),
                destination: RegionData::from(Arr::except($destinationDetails, 'label')),
                logo_url: null
            ));

            return ShippingData::collect($shippingOptions, DataCollection::class);

        } catch (RequestException $e) {
            report($e);
            return ShippingData::collect([], DataCollection::class);
        }
    }
}
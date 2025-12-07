<?php

return [
    'shipping_origin_code' => env('SHIPPING_ORIGIN_CODE', '11.05.07.2013'),
    'api_kurir' => [
        'username' => env('API_KURIR_USERNAME'),
        'password' => env('API_KURIR_PASSWORD')
    ],
    'rajaongkir' => [
    'api_key' => env('RAJAONGKIR_API_KEY'),
    'base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'),
    ],
];

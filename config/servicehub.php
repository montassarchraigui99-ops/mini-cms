<?php

return [
    'currency' => [
        'code' => 'TND',
        'symbol' => 'DT',
    ],

    'search' => [
        'max_radius_km' => (int) env('SERVICEHUB_MAX_RADIUS_KM', 50),
    ],

    'areas' => [
        'max_radius_km' => (int) env('SERVICEHUB_AREA_MAX_KM', 50),
    ],

    'uploads' => [
        'max_kb' => (int) env('SERVICEHUB_UPLOAD_MAX_KB', 2048),
    ],
];

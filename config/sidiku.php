<?php

return [
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin SIDIKU'),
        'email' => env('ADMIN_EMAIL', 'admin@sidiku.test'),
        'password' => env('ADMIN_PASSWORD', 'sidiku-tambangan'),
    ],
    'map' => [
        'default_lat' => (float) env('MAP_DEFAULT_LAT', -7.05),
        'default_lng' => (float) env('MAP_DEFAULT_LNG', 110.33),
        'default_zoom' => (int) env('MAP_DEFAULT_ZOOM', 15),
    ],
    'contact_whatsapp' => env('CONTACT_WHATSAPP', ''),
];

<?php

// Konfigurasi wilayah dan peta. Nilainya sengaja placeholder sampai wilayah final ditentukan (PRD 20.1).
return [
    'region_name' => env('APP_REGION_NAME', '[Nama Wilayah Belum Ditentukan]'),
    'region_code' => env('APP_REGION_CODE', '-'),
    'region_boundary_ref' => env('APP_REGION_BOUNDARY_REF', ''),
    'map_provider' => env('APP_MAP_PROVIDER', 'placeholder'),
    'max_photo_kb' => 1024,
    'seed_demo_reports' => env('SEED_DEMO_REPORTS', true),
];

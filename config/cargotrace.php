<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CargoTrace Group Scenario Configuration
    |--------------------------------------------------------------------------
    |
    | Centralized scenario parameters read from environment variables so
    | thresholds, routes, and KPIs can be adjusted without changing logic.
    |
    */

    'delay_threshold_hours' => (int) env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12),

    'primary_route' => env('CARGOTRACE_PRIMARY_ROUTE', 'Southeast Asia -> Europe'),

    'primary_exception' => env('CARGOTRACE_PRIMARY_EXCEPTION', 'CUSTOMS_HOLD'),

    'primary_kpi' => env('CARGOTRACE_PRIMARY_KPI', 'On-Time Delivery Rate'),

    'geocoding_url' => env('OPEN_METEO_GEOCODING_URL', 'https://geocoding-api.open-meteo.com/v1/search'),

    'weather_url' => env('OPEN_METEO_WEATHER_URL', 'https://api.open-meteo.com/v1/forecast'),
];

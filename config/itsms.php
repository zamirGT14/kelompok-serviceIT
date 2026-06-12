<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Service Level Agreement (SLA) Settings
    |--------------------------------------------------------------------------
    |
    | Define target response and resolution durations (in hours) for various
    | priority levels of bookings and consultations.
    |
    */

    'sla' => [
        'normal' => [
            'response_time_hours' => 24,
            'resolution_time_hours' => 48,
        ],
        'urgent' => [
            'response_time_hours' => 2,
            'resolution_time_hours' => 6,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Business & Financial Thresholds
    |--------------------------------------------------------------------------
    |
    | Basic fee rates, tax rules, and alert limits for low inventory.
    |
    */

    'business' => [
        'base_consultation_fee' => 50000,
        'onsite_visit_fee' => 100000,
        'low_stock_threshold' => 5,
        'default_currency' => 'IDR',
    ],

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | X-Laundry Platform Configuration
    |--------------------------------------------------------------------------
    | Static, environment-driven defaults. Most user-facing values are stored
    | in the `settings` table and editable from the admin panel; these serve
    | as sensible fallbacks for a fresh install.
    */

    'currency' => env('XLAUNDRY_CURRENCY', 'NGN'),
    'currency_symbol' => env('XLAUNDRY_CURRENCY_SYMBOL', '₦'),

    'payments' => [
        'paystack' => [
            'public_key' => env('PAYSTACK_PUBLIC_KEY'),
            'secret_key' => env('PAYSTACK_SECRET_KEY'),
            'merchant_email' => env('PAYSTACK_MERCHANT_EMAIL'),
        ],
        'flutterwave' => [
            'public_key' => env('FLUTTERWAVE_PUBLIC_KEY'),
            'secret_key' => env('FLUTTERWAVE_SECRET_KEY'),
            'encryption_key' => env('FLUTTERWAVE_ENCRYPTION_KEY'),
        ],
    ],

    'contact' => [
        'whatsapp' => env('WHATSAPP_NUMBER'),
        'phone' => env('CONTACT_PHONE'),
    ],

    'maps' => [
        'api_key' => env('GOOGLE_MAPS_API_KEY'),
    ],

    /*
    | The template ships three homepage layouts. This selects the default
    | active homepage; overridable via the `active_homepage` setting.
    */
    'homepages' => [
        'laundry-services' => 'Laundry Services',
        'dry-cleaning' => 'Dry Cleaning',
        'laundry-dry-services' => 'Laundry & Dry Services',
    ],

    /*
    | The configurable order status workflow. Each status has a human label,
    | a bootstrap colour for badges, and whether it counts as an "active"
    | (in-progress) order for dashboards. Statuses can be reordered freely.
    */
    'order_statuses' => [
        'pending' => ['label' => 'Pending', 'color' => 'secondary', 'active' => true],
        'pickup_scheduled' => ['label' => 'Pickup Scheduled', 'color' => 'info', 'active' => true],
        'rider_assigned' => ['label' => 'Rider Assigned', 'color' => 'info', 'active' => true],
        'rider_en_route' => ['label' => 'Rider En Route', 'color' => 'info', 'active' => true],
        'picked_up' => ['label' => 'Picked Up', 'color' => 'primary', 'active' => true],
        'received' => ['label' => 'Received at Laundry', 'color' => 'primary', 'active' => true],
        'washing' => ['label' => 'Washing', 'color' => 'primary', 'active' => true],
        'dry_cleaning' => ['label' => 'Dry Cleaning', 'color' => 'primary', 'active' => true],
        'ironing' => ['label' => 'Ironing', 'color' => 'primary', 'active' => true],
        'folding' => ['label' => 'Folding', 'color' => 'primary', 'active' => true],
        'quality_inspection' => ['label' => 'Quality Inspection', 'color' => 'primary', 'active' => true],
        'ready_for_delivery' => ['label' => 'Ready for Delivery', 'color' => 'warning', 'active' => true],
        'out_for_delivery' => ['label' => 'Out for Delivery', 'color' => 'warning', 'active' => true],
        'delivered' => ['label' => 'Delivered', 'color' => 'success', 'active' => false],
        'completed' => ['label' => 'Completed', 'color' => 'success', 'active' => false],
        'cancelled' => ['label' => 'Cancelled', 'color' => 'danger', 'active' => false],
    ],

    'payment_methods' => [
        'cash' => 'Cash on Delivery',
        'paystack' => 'Paystack (Card / Transfer)',
        'flutterwave' => 'Flutterwave',
        'bank_transfer' => 'Bank Transfer',
        'pos' => 'POS',
        'wallet' => 'Wallet',
    ],
];

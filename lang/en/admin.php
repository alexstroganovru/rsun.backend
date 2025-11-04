<?php

declare(strict_types=1);

return [
    'pages' => [
        'dashboard' => [
            'title' => 'Dashboard',
            'titleInMenu' => 'Dashboard',
        ],
        'crm' => [
            'title' => 'CRM',

            'order' => [
                'title' => 'Order',
            ],
            'request' => [
                'title' => 'Request',
            ],
            'client' => [
                'title' => 'Client',

                'customer' => [
                    'title' => 'Customer',
                ],
                'company' => [
                    'title' => 'Company',
                ],
            ],
        ],

        'shop' => [
            'title' => 'Shop',

            'product' => [
                'title' => 'Product',
            ],
            'category' => [
                'title' => 'Category',
            ],
            'brand' => [
                'title' => 'Brand',
            ],
            'coupon' => [
                'title' => 'Coupon',
            ],
            'discount' => [
                'title' => 'Discount',
            ],
        ],
        'payment' => [
            'title' => 'Payment',

            'invoice' => [
                'title' => 'Invoice',
            ],
        ],
        'warehouse' => [
            'title' => 'Warehouse',

            'warehouse' => [
                'title' => 'Warehouses',
            ],
            'product' => [
                'title' => 'Product',
            ],
        ],

        'setting' => [
            'title' => 'Setting',
        ],
    ],
];

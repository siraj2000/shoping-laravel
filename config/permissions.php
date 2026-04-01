<?php

return [
    'roles' => [
        'user' => [
            'label' => 'User',
            'permissions' => [],
        ],
        'admin' => [
            'label' => 'Admin',
            'permissions' => [
                'manage_products',
                'manage_categories',
                'manage_orders',
                'change_order_status',
                'export_orders',
                'manage_inventory',
            ],
        ],
        'super_admin' => [
            'label' => 'Super Admin',
            'permissions' => [
                'manage_products',
                'manage_categories',
                'manage_orders',
                'change_order_status',
                'export_orders',
                'manage_users',
                'manage_settings',
                'manage_admins',
                'manage_inventory',
                'manage_coupons',
            ],
        ],
    ],

    'permissions' => [
        'manage_products' => 'Manage products',
        'manage_categories' => 'Manage categories',
        'manage_orders' => 'Manage orders',
        'change_order_status' => 'Change order status',
        'export_orders' => 'Export orders',
        'manage_users' => 'Manage users',
        'manage_settings' => 'Manage settings',
        'manage_admins' => 'Manage admins',
        'manage_inventory' => 'Manage inventory',
        'manage_coupons' => 'Manage coupons',
    ],
];

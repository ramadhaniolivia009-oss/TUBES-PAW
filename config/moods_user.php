<?php

return [
    'allowed_roles' => ['customer', 'admin'],
    'default_role' => 'customer',

    'admin_company_domain' => '@moodstation_cafe.com',
    'locked_company_emails' => [
        'hello@moodsstation.local',
        'admin-company@moodsstation.local',
    ],
    'locked_password_prefix' => 'LOCKED_',

    'customer' => [
        'allow_public_register' => true,
        'forbidden_domains' => ['@moodstation_cafe.com'],
        'can_access_internal_admin' => false,
    ],

    'dashboard_routes' => [
        'customer' => 'dashboard',
        'admin' => 'admin.internal',
    ],
];
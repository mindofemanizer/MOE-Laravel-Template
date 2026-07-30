<?php

return [
    'default_engine' => env('TEMPLATE_ENGINE', 'placeholder'),

    'engines' => [
        'placeholder' => [
            'open_token' => '{{',
            'close_token' => '}}',
        ],
        'blade' => [
            'view_path' => resource_path('views/templates'),
            'cache_path' => storage_path('framework/views/templates'),
        ],
    ],

    'export' => [
        'pdf' => [
            'enabled' => true,
            'disk' => env('TEMPLATE_PDF_DISK', 'local'),
            'path' => env('TEMPLATE_PDF_PATH', 'templates/exports'),
        ],
        'docx' => [
            'enabled' => false,
        ],
    ],

    'versioning' => [
        'enabled' => true,
        'keep_versions' => 10,
    ],

    'validation' => [
        'require_all_variables' => true,
    ],
];

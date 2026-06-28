<?php

return [
    'msGetSchema' => [
        'file' => 'msGetSchema',
        'description' => 'Get JSON-LD schema',
        'properties' => [
            'id' => [
                'type' => 'numberfield',
                'value' => '',
            ],
            'resource' => [
                'type' => 'numberfield',
                'value' => '',
            ],
            'types' => [
                'type' => 'textfield',
                'value' => 'breadcrumblist',
            ],
            'json' => [
                'type' => 'combo-boolean',
                'value' => false,
            ],
        ]
    ],
    'msGetProductsCount' => [
        'file' => 'msGetProductsCount',
        'description' => 'msGetProductsCount snippet to get Minishop Products count',
        'properties' => [
            'ids' => [
                'type' => 'textfield',
                'value' => '',
            ],
            'addIds' => [
                'type' => 'combo-boolean',
                'value' => false,
            ],
            'thousandsSep' => [
                'type' => 'textfield',
                'value' => '',
            ],
            'addDecimals' => [
                'type' => 'combo-boolean',
                'value' => false,
            ],
            'decimalsSep' => [
                'type' => 'textfield',
                'value' => '.',
            ],
        ],
    ],
    'msGetProductsMinMaxPrice' => [
        'file' => 'msGetProductsMinMaxPrice',
        'description' => 'msGetProductsMinMaxPrice snippet to get minimum and maximum price of Minishop categories',
        'properties' => [
            'ids' => [
                'type' => 'textfield',
                'value' => '',
            ],
            'addIds' => [
                'type' => 'combo-boolean',
                'value' => false,
            ],
            'thousandsSep' => [
                'type' => 'textfield',
                'value' => '',
            ],
            'addDecimals' => [
                'type' => 'combo-boolean',
                'value' => false,
            ],
            'decimalsSep' => [
                'type' => 'textfield',
                'value' => '.',
            ],
        ],
    ],
    'msopProductMinMaxPrice' => [
        'file' => 'msopProductMinMaxPrice',
        'description' => 'msopProductMinMaxPrice snippet to get minimum and maximum price of Minishop products',
        'properties' => [
            'ids' => [
                'type' => 'textfield',
                'value' => '',
            ],
            'addIds' => [
                'type' => 'combo-boolean',
                'value' => false,
            ],
            'thousandsSep' => [
                'type' => 'textfield',
                'value' => '',
            ],
            'addDecimals' => [
                'type' => 'combo-boolean',
                'value' => false,
            ],
            'decimalsSep' => [
                'type' => 'textfield',
                'value' => '.',
            ],
        ],
    ],
];
<?php

/**
 * v1/location urRules
 */




return  [
    [
        'class' => 'yii\rest\UrlRule', 
        'controller' => [
            'v1/locations/countries' =>'v1/location/country',
            'v1/locations/regions' =>'v1/location/region',
            'v1/locations/divisions' =>'v1/location/division',
            'v1/locations/districts' =>'v1/location/district',

            //...
        ],
        'extraPatterns' => [
            //...
        ],
    ] ,
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => [
            'v1/locations/countries' =>'v1/location/country',

            //...
        ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET districts' => 'districts',
            'OPTIONS,GET search/districts' => 'search-districts',
            'OPTIONS,GET map' => 'map',
        ],
    ]
];


<?php

/**
 * v2/location urRules
 */




return  [
    [
        'class' => 'yii\rest\UrlRule', 
        'controller' => [
            'v2/locations/countries' =>'v2/location/country',
            'v2/locations/regions' =>'v2/location/region',
            'v2/locations/divisions' =>'v2/location/division',
            'v2/locations/districts' =>'v2/location/district',

            //...
        ],
        'extraPatterns' => [
            //...
        ],
    ] ,
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => [
            'v2/locations/countries' =>'v2/location/country',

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


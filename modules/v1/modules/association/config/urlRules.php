<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations' =>'v1/association/default'],
        'except' => ['create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' ,
            'OPTIONS,GET members/get' => 'members' ,
            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/member' =>'v1/association/member'],
        'except' => ['index','delete'],
        'extraPatterns' => [
            'OPTIONS,POST update' => 'update-member' ,

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine' =>'v1/association/tontine'],
        'except' => ['index','delete'],
        'extraPatterns' => [
            'OPTIONS,POST validate' => 'validate' ,
            'OPTIONS,POST buy' => 'payer' ,
            'OPTIONS,POST buy/fiol/{id}' => 'payer-fiol' ,
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST check/status/payment' => 'check-status-payment',
            'OPTIONS,POST check/status/payment/all' => 'check-status-payment-all',
            'OPTIONS,GET transaction/limit/{id}' => 'transaction-limit',
            'OPTIONS,GET member/with/data/{id}' => 'member-with-data',
            'OPTIONS,POST update/visibility/{id}' => 'update-visibility',
            'OPTIONS,GET commission/projet/{id}' => 'commission-projet',
            'OPTIONS,GET commission/structure/{id}' => 'commission-structure',
            'OPTIONS,GET commission/all' => 'commission-all',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/categories' =>'v1/association/category'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/documents' =>'v1/association/document'],
        'except' => ['view','index'],
        'extraPatterns' => [
            'OPTIONS,POST desable/{id}' => 'desable',
            'OPTIONS,POST validate/{id}' => 'validate',
            'OPTIONS,GET get/type' => 'get-type',
            'OPTIONS,GET get/type/one' => 'get-type-one',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/data/bank' =>'v1/association/data-finance'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/send/bank' =>'v1/association/send-bank'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,POST validate/{id}' => 'validate',
            'OPTIONS,GET stats/send/bank' => 'stats-send-bank',
            'OPTIONS,GET check/before/send' => 'check-before-send',

            //...
        ],
    ]
];

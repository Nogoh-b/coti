<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne' =>'v1/epargne/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/documents' =>'v1/epargne/document'],
        'except' => ['view','index'],
        'extraPatterns' => [
            'OPTIONS,POST desable/{id}' => 'desable',
            'OPTIONS,POST send' => 'send',
            'OPTIONS,GET get/type' => 'get-type',
            'OPTIONS,POST validate' => 'validate',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/send' =>'v1/epargne/epargne'],
        'except' => ['view','index','delete','update'],
        'extraPatterns' => [
            'OPTIONS,POST desable/{id}' => 'desable',
            'OPTIONS,POST validate/{id}' => 'validate',
            'OPTIONS,POST validate' => 'validate' ,
            'OPTIONS,GET get/code/cash' => 'get-code-cash' ,
            'OPTIONS,POST buy' => 'payer' ,
            'OPTIONS,POST check/status/payment' => 'check-status-payment',
            'OPTIONS,GET transaction/limit/{id}' => 'transaction-limit',
            'OPTIONS,POST check/status/payment/all' => 'check-status-payment-all',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/projets' =>'v1/epargne/projet'],
        
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET transaction/limit/{id}' => 'epargne-transaction-limit',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/data/bank' =>'v1/epargne/data-bank-operator'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/data/bank/member' =>'v1/epargne/data-bank-member'],
        
        'extraPatterns' => [
            'OPTIONS,GET check/pin' => 'check-pin-access-bank', 
            'OPTIONS,GET set/default/{id}' => 'set-default-data'

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/bank/operator' =>'v1/epargne/bank-operator'],
        
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST change/status/{id}' => 'set-active'

            //...
        ],
    ],
    
        
];

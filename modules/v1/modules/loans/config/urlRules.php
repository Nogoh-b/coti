<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/loans/commissions' =>'v1/loans/commissions'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' , 
            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/loans/penalities' =>'v1/loans/penalities'],
        'except' => ['create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' , 
            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/loans/deposit' =>'v1/loans/deposit-loans'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' ,
            'OPTIONS,POST send/loans' => 'send-loans',
            'OPTIONS,POST check/status/loans' => 'check-status-loans' 
            //...
        ],
    ],
];

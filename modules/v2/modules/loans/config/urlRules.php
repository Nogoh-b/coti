<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/loans/commissions' =>'v2/loans/commissions'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' , 
            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/loans/penalities' =>'v2/loans/penalities'],
        'except' => ['create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' , 
            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/loans/deposit' =>'v2/loans/deposit-loans'],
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

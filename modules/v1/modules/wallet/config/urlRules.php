<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/wallet/' =>'v1/wallet/default'],
        'except' => ['delete',  'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/wallet/transactions' =>'v1/wallet/transaction'],
        'except' => ['delete','create','update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST collections/primary' => 'collection-primary',
            'OPTIONS,POST collections/secondary' => 'collection-secondary',
            'OPTIONS,POST disbursement' => 'disbursement',

            //...
        ],
    ],
   
    
        
];

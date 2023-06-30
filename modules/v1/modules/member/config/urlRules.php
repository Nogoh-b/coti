<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/member' =>'v1/member/default'],
       // 'except' => ['index', 'create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET transaction/tontine/{id}' => 'transaction-tontine',
            'OPTIONS,GET transaction/fiol/tontine/{id}' => 'transaction-fiol-tontine',
            'OPTIONS,GET stats/{id}' => 'stats',
            'OPTIONS,GET epargne/transaction/limit/{id}' => 'epargne-transaction-limit',
            //'OPTIONS,GET set/code' => 'set-code'
            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/member/parrains' =>'v1/member/parrain'],
       'except' => ['index','delete'],
        'extraPatterns' => [
            //...
        ],
    ],
];

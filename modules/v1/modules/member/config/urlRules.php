<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/member' =>'v1/member/default'],
       // 'except' => ['index', 'create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET transaction/tontine/{id}' => 'transaction-tontine',
            'OPTIONS,GET transaction/structure' => 'transaction-structure',
            'OPTIONS,GET transaction/fiol/tontine/{id}' => 'transaction-fiol-tontine',
            'OPTIONS,GET stats/{id}' => 'stats',
            'OPTIONS,GET search' => 'search',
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

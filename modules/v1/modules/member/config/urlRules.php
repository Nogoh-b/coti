<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/member' =>'v1/member/default'],
       // 'except' => ['index', 'create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET transaction/tontine/{id}' => 'transaction-tontine'
            //...
        ],
    ]
];

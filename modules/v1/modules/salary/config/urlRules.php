<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/salary/deposit' =>'v1/salary/default'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' ,
            'OPTIONS,POST send/salary' => 'send-salary',
            'OPTIONS,POST set/base/salary' => 'set-base-salary' ,
            'OPTIONS,POST set/status/member/{id}' => 'set-status' ,
            'OPTIONS,POST check/status/salary' => 'check-status-salary'
            //...
        ],
    ],
];

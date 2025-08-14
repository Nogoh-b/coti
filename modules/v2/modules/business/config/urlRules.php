<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/business/ticket/product' =>'v2/business/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate/request' => 'validate-request' ,
            'OPTIONS,POST send/request' => 'send-request' ,

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/business/location/product' =>'v2/business/location'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST add/member/{id}' => 'add-member' ,
            'OPTIONS,POST desable/member' => 'desable-member' ,

            //...
        ],
    ],
];

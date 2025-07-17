<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/ads/users' =>'v1/ads/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ]
];

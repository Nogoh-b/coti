<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/ads/users' =>'v2/ads/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ]
];

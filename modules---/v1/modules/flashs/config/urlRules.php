<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/flashs' =>'v1/apps/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ]
];

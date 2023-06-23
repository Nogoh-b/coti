<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne' =>'v1/epargne/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ]
];

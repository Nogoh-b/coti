<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/admin/documents/type' =>'v1/admin/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ]
];

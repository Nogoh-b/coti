<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/admins' =>'v1/admin'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [

            //...
        ],
    ]
];

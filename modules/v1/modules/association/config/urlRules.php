<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations' =>'v1/association'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [

            //...
        ],
    ]
];

<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations' =>'v1/association/default'],
        'except' => ['create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' , 
            //...
        ],
    ],
];

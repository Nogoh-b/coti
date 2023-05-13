<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/persons' =>'v1/personne/default'],
        'except' => ['delete', 'create','index'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get'

            //...
        ],
    ]
];

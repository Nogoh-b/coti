<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/persons' =>'v1/personne'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [

            //...
        ],
    ]
];

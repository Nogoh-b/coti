<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/admin/users' =>'v1/admin/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/admin/documents/type' =>'v1/admin/document'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/admin/category/documents' =>'v1/admin/category-document'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/admin/documents/categories' =>'v1/admin/document-category-docuemnt'],
        'except' => ['index','update'],
        'extraPatterns' => [

            //...
        ],
    ],
];

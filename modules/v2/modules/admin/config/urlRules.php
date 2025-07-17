<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/admin/users' =>'v2/admin/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/admin/documents/type' =>'v2/admin/document'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/admin/category/documents' =>'v2/admin/category-document'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/admin/documents/categories' =>'v2/admin/document-category-docuemnt'],
        'except' => ['index','update'],
        'extraPatterns' => [

            //...
        ],
    ],
];

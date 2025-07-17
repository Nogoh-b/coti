<?php


return [
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v1/rbac/assignments' => 'v1/rbac/default',],
                'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                ],
            ],
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v1/rbac/permissions' => 'v1/rbac/permission',],
                //'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                    'OPTIONS,POST profile'=>'profile',
                    'OPTIONS,POST documents'=>'document',
                    'OPTIONS,POST user'=>'user',
                    'OPTIONS,POST images'=>'image'
                ],
            ],
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v1/rbac/rule/items' => 'v1/rbac/rule-item',],
                'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                    'OPTIONS,POST auth'=>'auth-item',
                ],
            ],
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v1/rbac/rule' => 'v1/rbac/rule',],
                'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                    'OPTIONS,POST auth'=>'auth-rule',
                ],
            ],
];


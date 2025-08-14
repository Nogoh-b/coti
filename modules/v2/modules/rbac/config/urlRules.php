<?php


return [
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v2/rbac/assignments' => 'v2/rbac/default',],
                'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                ],
            ],
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v2/rbac/permissions' => 'v2/rbac/permission',],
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
                'controller' => ['v2/rbac/rule/items' => 'v2/rbac/rule-item',],
                'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                    'OPTIONS,POST auth'=>'auth-item',
                ],
            ],
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v2/rbac/rule' => 'v2/rbac/rule',],
                'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                    'OPTIONS,POST auth'=>'auth-rule',
                ],
            ],
];


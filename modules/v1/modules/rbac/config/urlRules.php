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
                'controller' => ['v1/rbac/profile' => 'v1/rbac/rule-profile',],
                'except' => ['view','index','delete','update'],
                'extraPatterns' => [
                    'OPTIONS,POST rule/update'=>'update-rule',
                    'OPTIONS,POST rule/disable'=>'disable-rule',
                ],
            ],
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v1/rbac/permissions' => 'v1/rbac/permission',],
                //'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                    'OPTIONS,POST doc'=>'document',
                    'OPTIONS,POST doc/comment'=>'comment-document',
                    'OPTIONS,POST post'=>'post',
                    'OPTIONS,POST post/comment'=>'comment-post',
                    'OPTIONS,POST profile'=>'profile',
                    'OPTIONS,POST teacher'=>'teacher',
                    'OPTIONS,POST collaboration'=>'collaboration',
                    'OPTIONS,POST notification'=>'notification',
                    'OPTIONS,POST search'=>'search',
                    'OPTIONS,POST citation'=>'citation',
                    'OPTIONS,POST figure'=>'figure',
                    'OPTIONS,POST formula'=>'formula',
                    'OPTIONS,POST quote/user'=>'quote-user',
                    'OPTIONS,POST institution'=>'institution',
                    'OPTIONS,POST contact'=>'contact',
                    'OPTIONS,POST note/resource'=>'note',
                ],
            ],
            [
                'class' => 'yii\rest\UrlRule',
                'controller' => ['v1/rbac/rule/items' => 'v1/rbac/rule-item',],
                'except' => ['create','view', 'update','index','delete'],
                'extraPatterns' => [
                    'OPTIONS,POST auth'=>'auth-item',
                    'OPTIONS,POST set'=>'set-auth-item',
                ],
            ],
];


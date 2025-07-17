<?php

/**
 * v2/apps urRules
 */




return  [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => [
            'v1/apps' => 'v1/apps/default',
        ],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET info' => 'info',
        ],
    ],
];


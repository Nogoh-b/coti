<?php

/**
 * v2/apps urRules
 */




return  [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => [
            'v2/apps' => 'v2/apps/default',
        ],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET info' => 'info',
        ],
    ],
];


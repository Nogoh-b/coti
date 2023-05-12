<?php

/**
 * v1/i18n Rules
 */

return [
    [
        'class' => 'yii\rest\UrlRule', 
        'controller' => ['v1/i18n/messages' => 'v1/i18n/message',],
        'extraPatterns' => [
            'set-language' => 'set-language',
            'OPTIONS,POST set' => 'set-message',
            'OPTIONS,POST generate' => 'generate',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/i18n/message/sources' => 'v1/i18n/source-message',],
        'extraPatterns' => [
            'OPTIONS,POST copy'=>'copy',
            'OPTIONS,POST un-set'=>'un-set',

        ],
    ]
];


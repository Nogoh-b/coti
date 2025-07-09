<?php

return [
    /*
    'translations' => [
        'app*' => [
            'class' => 'yii\i18n\DbMessageSource',
            // set target language to be Russian
            'language' => 'en-EN',
            //'basePath' => '@app/modules/v1/modules/i18n/messages',
            //'sourceLanguage' => 'xxx',
            'fileMap' => [
                'app' => 'app.php',
                'app/error' => 'error.php',
            ],
        ],
    ],
    */
    'translations' => [

        '*' => [

            'class' => 'yii\i18n\DbMessageSource',

            'forceTranslation' => true,

            //'sourceMessageTable' => '{{%source_message}}',

            //'messageTable' => '{{%message}}',

            'enableCaching' => false,

            'cachingDuration' => 3600,

            'sourceLanguage' => 'en-US'

        ],

    ],

];
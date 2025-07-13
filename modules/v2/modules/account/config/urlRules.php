<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/account' =>'v2/account/user'],
        'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,POST association/signup' => 'signup-association' ,
            'OPTIONS,POST sub/association/signup' => 'signup-sub-association' ,
            'OPTIONS,POST member/signup' => 'signup-member' ,
            'OPTIONS,POST admin/signup' => 'signup-admin' ,
            'OPTIONS,POST member/fiol/signup' => 'signup-member-fiol' ,
            'OPTIONS,POST login' => 'login',
            'OPTIONS,POST login/pin' => 'login-pin',
            'OPTIONS,POST login/desable' => 'login-desable',
            'OPTIONS,POST,GET logout' => 'logout',
            'OPTIONS,POST forgot/password' => 'forgot-password',
            'OPTIONS,POST reset/email' => 'reset-email',
            'OPTIONS,POST reset/password' => 'reset-password',
            'OPTIONS,POST desable/account' => 'send-desable-account',
            'OPTIONS,POST reset/username' => 'reset-username',
            'OPTIONS,POST reset/phone' => 'reset-phone',
            'OPTIONS,POST update/image' => 'update-image',
            'OPTIONS,GET delete/image' => 'delete-image',
            'OPTIONS,POST reset/password/forgot' => 'reset-password-forgot',
            'OPTIONS,GET check/pin/password/forgot' => 'check-pin-password-forgot',
            'OPTIONS,GET check/pin/login' => 'check-pin-login',
            'OPTIONS,GET access/refresh/token' => 'refresh-token',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/account/want/to/delete' =>'v2/account/user-delete'],
        'except' => ['delete',  'update', ],
        'extraPatterns' => [
            'OPTIONS,GET send' => 'is-send',            //...
        ],
    ]
];

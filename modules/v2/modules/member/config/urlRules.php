<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/member' =>'v2/member/default'],
       // 'except' => ['index', 'create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/kyc'                                  => 'kyc_index',
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET transaction/tontine/{id}' => 'transaction-tontine',
            'OPTIONS,GET transaction/structure' => 'transaction-structure',
            'OPTIONS,GET transaction/fiol/tontine/{id}' => 'transaction-fiol-tontine',
            'OPTIONS,GET stats/{id}' => 'stats',
            'OPTIONS,GET {id}/validate-customer' => 'validate-customer',
            'OPTIONS,GET search' => 'search',
            //'OPTIONS,GET set/code' => 'set-code'
            
            

            // KYC endpoints 
            'OPTIONS,GET {id}/kyc/<documentId:\d+>'                   => 'kyc_view',
            'OPTIONS,POST {id}/kyc/upload'                        => 'kyc_upload', 
            'OPTIONS,PATCH {id}/kyc/<documentId:\d+>/validate'        => 'kyc_validate',
            'OPTIONS,PATCH {id}/kyc/<documentId:\d+>/refuse'          => 'kyc_refuse',
            'OPTIONS,GET {id}/kyc/pending'                        => 'kyc_pending',
            'OPTIONS,GET {id}/kyc/validated'                      => 'kyc_validated',
            'OPTIONS,GET {id}/kyc/refused'                        => 'kyc_refused',
            // KYC statistics for a user: validated, refused, missing counts
            'OPTIONS,GET {id}/kyc/stats'                          => 'kyc-stats',
            'OPTIONS,GET kyc/sync'                          => 'kyc-sync',
            'OPTIONS,GET kyc/sync-coti-core'                          => 'kyc-sync-coti-core',
            // List total pending KYC documents across all accounts
            'OPTIONS,GET kyc/list'                        => 'kyc-list',
            'OPTIONS,POST {id}/bank-systems/<bankSystemId>/validate-account' => 'validate-account-epargne',

        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/member/kyc/default' =>'v2/member/kyc'],
       // 'except' => ['index', 'create','delete'],
        'extraPatterns' => [
            

        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/member/parrains' =>'v2/member/parrain'],
       'except' => ['index','delete'],
        'extraPatterns' => [
            //...
        ],
    ],
];

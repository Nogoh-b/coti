<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations' =>'v1/association/default'],
        'except' => ['create','delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate' => 'validate' ,             
            'OPTIONS,GET data/bank/{id}' => 'data-bank',
            'OPTIONS,POST public/visibility' => 'visibility' , 
            'OPTIONS,POST set/validate/auto/members' => 'set-validate-auto-member' , 
            'OPTIONS,GET pending' => 'pending' ,
            'OPTIONS,GET search' => 'search' ,
            'OPTIONS,GET members/get' => 'members' ,
            'OPTIONS,GET commissions/{id}' => 'commission-structure',
            'OPTIONS,GET commissions/limit' => 'commission-structure-limit',
            'OPTIONS,GET commissions/all' => 'commission-all',
            'OPTIONS,GET commissions/all/limit' => 'commission-all-limit',
            'OPTIONS,GET projet/close/user/{id}' => 'project-close-user' ,
            'OPTIONS,GET transactions/send/to/bank/limit' => 'send-to-banck-transaction' ,
            'OPTIONS,GET stats/send/to/bank/limit' => 'send-to-banck-stats' ,
            'OPTIONS,GET export/members/{id}' => 'export-member',
            'OPTIONS,GET get/transactions/{id}' => 'get-all-transactions-structure' 
            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/member' =>'v1/association/member'],
        'except' => ['index','delete'],
        'extraPatterns' => [
            'OPTIONS,POST update' => 'update-member' ,

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine/members' =>'v1/association/member-projet'],
        'pluralize' => false,
        'extraPatterns' => [
            'POST  reasons' => 'get-reasons',
            // 'OPTIONS,GET {id}/members' => 'get-all-member',
            'OPTIONS,GET {id}/member-projets/<memberId:\d+>' => 'get-member',
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine' =>'v1/association/tontine'],
        'except' => ['index','delete'],
        'extraPatterns' => [
            'OPTIONS,POST validate/{id}' => 'validate' ,
            'OPTIONS,POST close/{id}' => 'close' ,
            'OPTIONS,POST buy' => 'payer' ,
            'OPTIONS,POST buy/fiol/{id}' => 'payer-fiol' ,
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET {id}/members/<memberId:\d+>' => 'get-member',
            'OPTIONS,POST check/status/payment' => 'check-status-payment',
            'OPTIONS,POST check/status/disbursement' => 'check-status-disbursement',
            'OPTIONS,GET get/status/payment' => 'get-status-payment',
            'OPTIONS,POST validate/payment/gold' => 'validate-payment-gold',
            'OPTIONS,POST check/status/payment/all' => 'check-status-payment-all',
            'OPTIONS,GET transaction/limit/{id}' => 'transaction-limit',
            'OPTIONS,GET member/with/data/{id}' => 'member-with-data',
            'OPTIONS,POST update/visibility/{id}' => 'update-visibility',
            'OPTIONS,POST can/pay/other/{id}' => 'can-pay-other',
            'OPTIONS,POST can/set/amount/{id}' => 'can-set-amount',
            'OPTIONS,POST update/commission/{id}' => 'update-commission',
            'OPTIONS,GET commissions/{id}' => 'commission-projet',
            'OPTIONS,GET commissions/limit' => 'commission-projet-limit',
            'OPTIONS,GET commissions/grille' => 'commission-grille',
            'OPTIONS,POST add/member/{id}' => 'add-member',
            'OPTIONS,POST add/one/member' => 'add-one-member',
            'OPTIONS,POST set/token' => 'set-token',
            'OPTIONS,POST set/date/separate' => 'set-date-separate', 
            'OPTIONS,POST desable/member' => 'desable-member',
            'OPTIONS,POST cotisation/validate/clause/{id}' => 'validate-clause',
            'OPTIONS,POST set/see/all/member/{id}' => 'see-all-member',
            'OPTIONS,GET transactions/pending' => 'transaction-pending',
            'OPTIONS,GET order/member/auto' => 'order-auto-member',
            'OPTIONS,POST permute/member' => 'permute-member', 
            'OPTIONS,GET start/cotisation/{id}' => 'start-cotisation',
            'OPTIONS,GET reporting/cotisation/{id}' =>  'reporting-cotisation',
            'OPTIONS,GET check/round' => 'check-round', 
            'OPTIONS,GET transaction/cotisation/member' => 'transaction-member-cotisation', 
            'OPTIONS,POST call/back/transaction' => 'call-back-transaction',
            'OPTIONS,POST set/all/solde/transaction' => 'set-all-transation',
            'OPTIONS,GET get/transactions/by/member' => 'get-tranasaction-round-by-member-place'
            

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine/activities' =>'v1/association/activity'],
       
        'extraPatterns' => [
            'OPTIONS,POST validate/{id}' => 'validate' ,
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST desable/{id}' => 'desable' ,
            

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine/activities/notations' =>'v1/association/notation-activity'],
        'except' => ['delete'],
        'extraPatterns' => [

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/categories' =>'v1/association/category'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET commissions/{id}' => 'commission-category',
            'OPTIONS,GET commissions/limit' => 'commission-category-limit',
            'OPTIONS,GET projets/{id}' => 'projets',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/documents' =>'v1/association/document'],
        'except' => ['view','index'],
        'extraPatterns' => [
            'OPTIONS,POST desable/{id}' => 'desable',
            'OPTIONS,POST validate/{id}' => 'validate',
            'OPTIONS,GET get/type' => 'get-type',
            'OPTIONS,GET get/type/one' => 'get-type-one',
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine/documents' =>'v1/association/document-tontine'],
        'except' => ['view','index','create'],
        'extraPatterns' => [
            'OPTIONS,POST add' => 'add'

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/data/bank' =>'v1/association/data-finance'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate/{id}' => 'validate-data-bank',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/data/bank/provider' =>'v1/association/data-finance-provider'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST validate/{id}' => 'validate-data-bank',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/send/bank' =>'v1/association/send-bank'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,POST validate' => 'validate',
            'OPTIONS,GET stats' => 'stats-send-bank',
            'OPTIONS,GET check/before' => 'check-before-send',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/send/mobile/money' =>'v1/association/send-to-mobile-money'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,POST validate/{id}' => 'validate',
            'OPTIONS,POST revoke/{id}' => 'revoke',
            'OPTIONS,GET get/transaction' => 'get-status',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine/want/pay/receive' =>'v1/association/want-pay-receive-tontine'],
        'except' => ['delete','update'],
        'extraPatterns' => [
            'OPTIONS,POST validate' => 'validate-pay-receive',
            'OPTIONS,GET stats' => 'stats-pay-receive',
            'OPTIONS,GET check/before/{id}' => 'check-before-init',
            'OPTIONS,GET check/before/{id}/member/<idMember:\d+>' => 'check-before-init',
            'OPTIONS,GET payer/tontine' => 'payer-tontine',
            'OPTIONS,GET {id}/<ressource>' => 'get',
            

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine/pay/receive' =>'v1/association/pay-receive-tontine'],
        'except' => ['delete','update'],
        'extraPatterns' => [
            'OPTIONS,GET conflics' => 'conflic-pay-receive',
            'OPTIONS,GET stats' => 'stats-pay-receive',            
            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine/step' =>'v1/association/step-tontine'],
       // 'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET close/{id}' => 'close-step',
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/subscription-plans-associations' => 'v1/association/subscription-plan'],
        'pluralize' => false,
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations' =>'v1/association/association-subscriptions'],
        'pluralize' => false,
        'extraPatterns' => [
            'GET  {id}/all-subscriptions' => 'by-association',
            'GET  all-subscriptions' => 'by-associations',
            'GET  test' => 'test',
            'POST {id}/subscriptions/suscribe' => 'suscribe',
            'GET  {id}/subscriptions/check-subscription-state' => 'check-status',
            'GET subscriptions/{id}/cancel' => 'cancel',
            'POST {id}/subscriptions/renew' => 'renew',
            'GET {person_id}/by-person' => 'by-person',
            'GET subscriptions' => 'by-person',
        ],
    ],

    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine' =>'v1/association/reasons'],
        'pluralize' => false,
        'extraPatterns' => [
            'POST  reasons' => 'get-reasons',
        ],
    ],

    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/associations/tontine/requests' =>'v1/association/membership-request'],
        'pluralize' => false,
        'extraPatterns' => [
            'POST  admin/join/parrain' => 'admin-request-join-parrain',
            'POST  admin/join/member' => 'admin-request-join-member',
            'POST  admin/exit' => 'admin-request-exit',
            'GET   admin/accept/{id}' => 'admin-accept',
            'GET   admin/refuse/{id}' => 'admin-refuse',
            'POST  parrain/join/fiol' => 'parrain-request-join-fiol',
            'POST  parrain/join/admin' => 'parrain-request-join-admin',
            'POST  parrain/exit/fiol' => 'parrain-request-exit-fiol',
            'GET   parrain/accept/{id}' => 'parrain-accept',
            'GET   parrain/refuse/{id}' => 'parrain-refuse',
            'GET   fiol/accept/{id}' => 'fiol-accept',
            'GET   fiol/refuse/{id}' => 'fiol-refuse',
            'POST  fiol/join' => 'fiol-request-join',
            'POST  fiol/exit' => 'fiol-request-exit',
            'GET   member/accept/{id}' => 'member-accept',
            'GET   member/refuse/{id}' => 'member-refuse',
            'POST  member/join' => 'member-request-join',
            'POST  member/exit' => 'member-request-exit',
            'POST  get/all' => 'get-all-requests',
        ],
    ],

];

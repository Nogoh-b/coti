<?php
// Aggregated URL rules for module épargne
// File: modules/v1/modules/epargne/config/urlRules.php

return [

    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => [
            'v1/epargne/epargne-accounts' => 'v1/epargne/epargne-account',
            ],
        'pluralize'   => false,
        'extraPatterns' => [
            'PATCH {id}/disable'   => 'disable',   // Désactiver un compte
            'PATCH {id}/enable'    => 'enable',    // Réactiver un compte
            'GET inactives'        => 'inactives', // Comptes désactivés
            'GET {id}/balance'     => 'balance',   // Voir solde actuel
            'GET {id}/activity'    => 'activity',  // Historique d’activités
            'GET {id}/summary'     => 'summary',   // Résumé complet
            'GET {id}/summary'     => 'summary',   // Résumé complet
            'GET {id}/pending-docs'     => 'summary',   // Résumé complet
            'GET <number_saving_account>' => 'view-account',
            'GET <number_saving_account>/update-code-cash' => 'update-code-cash',

        ],
    ],

    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => [
            'v1/epargne/account-types'    => 'v1/epargne/epargne-account-type',
            ],
        'pluralize'   => false,
        'extraPatterns' => [
        ],
    ],

    // Transactions d'épargne 
    /*[
        'class'       => 'yii\rest\UrlRule',
        'controller'  => ['v1/epargne/epargne-transactions' => 'v1/epargne/transaction-epargne-account'],
        'pluralize'   => false,
        'extraPatterns' => [
            'PATCH {id}/disable'        => 'disable',  // Désactiver une transaction
            'GET account/{accountId}'   => 'account',  // Transactions d’un compte
            'GET member/{personneId}'   => 'member',   // Transactions d’un membre
            'GET search'                => 'search',   // Filtrer par date, type, statut
            'POST transfer'             => 'transfer', // Virement entre comptes
        ],
    ],*/
    [
        'class'      => 'yii\rest\UrlRule',
        'controller'  => ['v1/epargne/transactions' => 'v1/epargne/transaction-epargne-account'],
        'pluralize'  => false,
        'extraPatterns' => [
            'POST transactions'        => 'transactions',
            'POST withdraw_cash'       => 'withdraw-cash',
            'POST deposit_cheque'      => 'deposit-cheque',
            'POST momo_deposit'        => 'momo-deposit',
            'POST om_deposit'          => 'om-deposit',
            'POST credit_interest'     => 'credit-interest',
            'POST e_wallet_deposit'    => 'e-wallet-deposit',
            'POST momo_withdrawal' => 'momo-withdrawal',
            'POST init-withdrawal' => 'init-withdrawal',
            'POST validate-withdrawal' => 'validate-withdrawal',
            'POST internal_transfer'   => 'internal-transfer',
            'GET'                      => 'index',
            'GET om'                 => 'transactions-om',
            'GET momo'                   => 'transactions-momo',
            'GET wallet_deposit'       => 'wallet-deposit',
            'GET wallet_withdrawal'    => 'wallet-withdrawal',
            'GET <id>'                 => 'view',
            'GET account/<code_customer:\d+>' => 'transactions-account',
            'GET account/<code_customer:\d+>/om' => 'transactions-account-om',
            'GET account/<code_customer:\d+>/momo' => 'transactions-account-momo',
        ],
    ],

    // Projets d'épargne 
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v1/epargne/epargne-projects' => 'v1/epargne/projet-epargne'],
        'pluralize'   => false,
        'extraPatterns' => [
            'PATCH {id}/disable'      => 'disable',      // Désactiver un projet
            'PATCH {id}/enable'       => 'enable',       // Réactiver un projet
            'GET member/<memberId:\d+>'   => 'member',       // Projets d’un membre
            'GET {id}/status'         => 'status',       // Progression du projet
            'GET {id}/transactions'   => 'transactions', // Historique de transaction projet
        ],
    ],

    // Systèmes bancaires 
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v1/epargne/bank-systems' => 'v1/epargne/bank-system'],
        'pluralize'   => false,
        'extraPatterns' => [
            'PATCH {id}/disable'    => 'disable',   // Désactiver une banque
            'PATCH {id}/enable'     => 'enable',    // Réactiver une banque
            'GET inactives'         => 'inactives', // Banques désactivées
            'GET {id}/customers'         => 'list-customers', 
        ],
    ],

    // Produits financiers fileciteturn18file2
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v1/epargne/product-market' => 'v1/epargne/product-market'],
        'pluralize'   => false,
        'extraPatterns' => [
            'PATCH {id}/disable'    => 'disable',    // Désactiver un produit
            'PATCH {id}/enable'     => 'enable',     // Réactiver un produit
            'GET inactives'         => 'inactives',  // Produits désactivés
        ],
    ],

    // Reporting et statistiques fileciteturn18file2
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => [
            'v1/epargne/reports/epargne'  => 'v1/epargne/reports-epargne',
            'v1/epargne/reports/projects' => 'v1/epargne/reports-projects',
            'v1/epargne/reports/members'  => 'v1/epargne/reports-members',
            'v1/epargne/dashboard'        => 'v1/epargne/dashboard-epargne',
        ],
        'pluralize'   => false,
    ],

    // Notifications & alertes fileciteturn18file2
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v1/epargne/notifications' => 'v1/epargne/notifications'],
        'pluralize'   => false,
        'extraPatterns' => [
            'POST epargne-reminder' => 'epargne-reminder',   // Relancer un membre
            'POST goal-reached'     => 'goal-reached',       // Objectif atteint
            'POST account-status'   => 'account-status',     // Alerte changement de statut compte
        ],
    ],

    // Sécurité & audit fileciteturn18file2
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v1/epargne/audit' => 'v1/epargne/audit'],
        'pluralize'   => false,
        'extraPatterns' => [
            'GET epargne/account/{id}'     => 'account',       // Log d’un compte
            'GET epargne/project/{id}'     => 'project',       // Historique d’un projet
            'GET epargne/transaction/{id}' => 'transaction',   // Historique d’une transaction
            'GET security/verify-access'   => 'verify-access', // Vérifier droit d’accès
            'GET security/token-usage'     => 'token-usage',   // Historique des jetons utilisés
        ],
    ],

    [
        'class'         => 'yii\rest\UrlRule',
        'controller'    => ['v1/epargne/location' => 'v1/epargne/location'],
        'pluralize'     => false,
        'extraPatterns' => [
            'GET countries'                              => 'countries',
            'GET countries/<countryId:\d+>/regions'      => 'regions',
            'GET regions/<regionId:\d+>/divisions'   => 'divisions',
            'GET divisions/<divisionId:\d+>/districts'       => 'districts',
            'GET districts/<districtId:\d+>/cities'      => 'location-cities',
            'GET cities/search'                          => 'search-location-city',
        ],
    ],
    [
        'class'      => 'yii\\rest\\UrlRule',
        'controller' => ['v1/epargne/documents' => 'v1/epargne/document'],
        'pluralize'  => false,
        'extraPatterns' => [
            'GET pending'                => 'pending',
            'GET validated'              => 'pending',
            'GET refused'                => 'pending',
            'GET saving-account/<id>'    => 'saving-account',
            'GET <id>'                   => 'view',
            'POST'                       => 'create',
            'POST upload'                => 'upload',
            'PATCH <id>/validate'        => 'validate',
            'PATCH <id>/refuse'          => 'refuse',
            'GET <accountId>/stats'      => 'stats',
        ],
    ],





[
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne' =>'v1/epargne/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    /*[
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/documents' =>'v1/epargne/document'],
        'except' => ['view','index'],
        'extraPatterns' => [
            'OPTIONS,POST desable/{id}' => 'desable',
            'OPTIONS,POST upload' => 'upload',
            'OPTIONS,GET get/type' => 'get-type',
            'OPTIONS,POST validate' => 'validate',

            //...
        ],
    ],*/
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/send' =>'v1/epargne/epargne'],
        'except' => ['view','index','delete','update'],
        'extraPatterns' => [
            'OPTIONS,POST desable/{id}' => 'desable',
            'OPTIONS,POST validate/{id}' => 'validate',
            'OPTIONS,POST validate' => 'validate' ,
            'OPTIONS,GET get/code/cash' => 'get-code-cash' ,
            'OPTIONS,POST buy' => 'payer' ,
            'OPTIONS,POST check/status/payment' => 'check-status-payment',
            'OPTIONS,GET transaction/limit/{id}' => 'transaction-limit',
            'OPTIONS,POST check/status/payment/all' => 'check-status-payment-all',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/projets' =>'v1/epargne/projet'],
        
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET transaction/limit/{id}' => 'epargne-transaction-limit',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/data/bank' =>'v1/epargne/data-bank-operator'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/data/bank/member' =>'v1/epargne/data-bank-member'],
        
        'extraPatterns' => [
            'OPTIONS,GET check/pin' => 'check-pin-access-bank', 
            'OPTIONS,GET set/default/{id}' => 'set-default-data'

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/epargne/bank/operator' =>'v1/epargne/bank-operator'],
        
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,POST change/status/{id}' => 'set-active'

            //...
        ],
    ],


];

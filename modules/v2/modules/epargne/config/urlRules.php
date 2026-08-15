<?php
// Aggregated URL rules for module épargne
// File: modules/v2/modules/epargne/config/urlRules.php

return [

    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => [
            'v2/epargne/epargne-accounts' => 'v2/epargne/epargne-account',
            ],
        'pluralize'   => false,
        'extraPatterns' => [
            'PATCH {id}/disable'   => 'disable',   // Désactiver un compte
            'PATCH {id}/enable'    => 'enable',    // Réactiver un compte
            'GET inactives'        => 'inactives', // Comptes désactivés
            'GET {id}/balance'     => 'balance',   // Voir solde actuel
            'GET {id}/activity'    => 'activity',  // Historique d’activités
            'GET {id}/summary'     => 'summary-account',   // Résumé complet
            'GET summary'     => 'summary',   // Résumé complet
            'OPTIONS,GET <amount>/check-fund' => 'check-available-fund',
            'OPTIONS,GET <promo_code>/check-partner' => 'check-partner',
            'OPTIONS,GET <commercial_code>/check-commercial' => 'check-commercial',
            'GET {id}/pending-docs'     => 'summary',   // Résumé complet
            'GET <number_saving_account>' => 'view-account',
            'GET <number_saving_account>/update-code-cash' => 'update-code-cash',

        ],
    ],

    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => [
            'v2/epargne/account-types'    => 'v2/epargne/epargne-account-type',
            ],
        'pluralize'   => false,
        'extraPatterns' => [
        ],
    ],

    // Transactions d'épargne 
    /*[
        'class'       => 'yii\rest\UrlRule',
        'controller'  => ['v2/epargne/epargne-transactions' => 'v2/epargne/transaction-epargne-account'],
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
        'controller'  => ['v2/epargne/transactions' => 'v2/epargne/transaction-epargne-account'],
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
            'POST om_withdrawal' => 'om-withdrawal',
            'POST init-withdrawal' => 'init-withdrawal',
            'POST validate-withdrawal' => 'validate-withdrawal',
            'POST internal_transfer'   => 'internal-transfer',
            'GET'                      => 'index',
            'GET om'                 => 'transactions-om',
            'GET momo'                   => 'transactions-momo',
            'GET wallet_deposit'       => 'wallet-deposit',
            'GET wallet_withdrawal'    => 'wallet-withdrawal',
            'GET <id>'                 => 'view',
            'GET check/<reference>'                 => 'check-payment',
            'GET check-init-payment/<code>'                 => 'check-init-payment',
            'GET account/<id>' => 'transactions-account',
            // 'GET account/<code_customer:\d+>/om' => 'transactions-account-om',
            // 'GET account/<code_customer:\d+>/momo' => 'transactions-account-momo',
        ],
    ],

    // Projets d'épargne 
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v2/epargne/epargne-projects' => 'v2/epargne/projet-epargne'],
        'pluralize'   => false,
        'extraPatterns' => [
            // 'OPTIONS,GET {id}/<ressource>' => 'get',
            'PATCH {id}/disable'      => 'disable',      // Désactiver un projet
            'PATCH {id}/enable'       => 'enable',       // Réactiver un projet
            'POST {id}/buy'           => 'buy',       
            'GET stats'           => 'stats',       
            'GET member/<memberId:\d+>'   => 'member',       // Projets d’un membre
            'GET {id}/status'         => 'status',       // Progression du projet
            'GET {id}/transactions'   => 'transactions', // Historique de transaction projet
            'GET {id}/transactions'   => 'transactions', // Historique de transaction projet
        ],
    ],

    // Systèmes bancaires 
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v2/epargne/bank-systems' => 'v2/epargne/bank-system'],
        'pluralize'   => false,
        'extraPatterns' => [
            'PATCH {id}/disable'    => 'disable',   // Désactiver une banque
            'PATCH {id}/enable'     => 'enable',    // Réactiver une banque
            'GET inactives'         => 'inactives', // Banques désactivées
            'GET {id}/customers'         => 'list-customers',
            'GET customer/{id}'         => 'get-customer',
            'GET {id}/customer/checkEmail'         => 'check-customer-email',
            'POST request-link-existing-account' => 'request-link-existing-account',
            'GET request-list' => 'request-list',
            'POST validate-linked-account/<personneId:\d+>' => 'validate-linked-account',

 
        ],
    ],

    // Produits financiers fileciteturn18file2
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v2/epargne/product-market' => 'v2/epargne/product-market'],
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
            'v2/epargne/reports/epargne'  => 'v2/epargne/reports-epargne',
            'v2/epargne/reports/projects' => 'v2/epargne/reports-projects',
            'v2/epargne/reports/members'  => 'v2/epargne/reports-members',
            'v2/epargne/dashboard'        => 'v2/epargne/dashboard-epargne',
        ],
        'pluralize'   => false,
    ],

    // Notifications & alertes fileciteturn18file2
    [
        'class'       => 'yii\\rest\\UrlRule',
        'controller'  => ['v2/epargne/notifications' => 'v2/epargne/notifications'],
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
        'controller'  => ['v2/epargne/audit' => 'v2/epargne/audit'],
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
        'controller'    => ['v2/epargne/location' => 'v2/epargne/location'],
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
        'controller' => ['v2/epargne/documents' => 'v2/epargne/document'],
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
        'controller' => ['v2/epargne' =>'v2/epargne/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    /*[
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/epargne/documents' =>'v2/epargne/document'],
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
        'controller' => ['v2/epargne/send' =>'v2/epargne/epargne'],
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
        'controller' => ['v2/epargne/projets' =>'v2/epargne/projet'],
        
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET transaction/limit/{id}' => 'epargne-transaction-limit',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/epargne/data/bank' =>'v2/epargne/data-bank-operator'],
        'except' => ['delete'],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/epargne/data/bank/member' =>'v2/epargne/data-bank-member'],
        
        'extraPatterns' => [
            'OPTIONS,GET check/pin' => 'check-pin-access-bank', 
            'OPTIONS,GET set/default/{id}' => 'set-default-data'

            //...
        ],
    ],
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v2/epargne/bank/operator' =>'v2/epargne/bank-operator'],
        
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',
            'OPTIONS,GET check-fund/<amount>' => 'check-available-fund',
            'OPTIONS,POST change/status/{id}' => 'set-active',
            'OPTIONS,POST update-sold' => 'update-sold'

            //...
        ],
    ],


];

<?php

use yii\helpers\ArrayHelper;

$i18n = require __DIR__ . '/../modules/i18n/config/urlRules.php';
$location = require __DIR__ . '/../modules/location/config/urlRules.php';
$account = require __DIR__ . '/../modules/account/config/urlRules.php';
$rbac = require __DIR__ . '/../modules/rbac/config/urlRules.php';
$assoc = require __DIR__ . '/../modules/association/config/urlRules.php';
$admin = require __DIR__ . '/../modules/admin/config/urlRules.php';
$member = require __DIR__ . '/../modules/member/config/urlRules.php';
$epargne = require __DIR__ . '/../modules/epargne/config/urlRules.php';
$apps = require __DIR__ . '/../modules/apps/config/urlRules.php';
$ads = require __DIR__ . '/../modules/ads/config/urlRules.php';
$wallet = require __DIR__ . '/../modules/wallet/config/urlRules.php';
$loans = require __DIR__ . '/../modules/loans/config/urlRules.php';
$salary = require __DIR__ . '/../modules/salary/config/urlRules.php';
$business = require __DIR__ . '/../modules/business/config/urlRules.php';
$flashs = require __DIR__ . '/../modules/flashs/config/urlRules.php';

$urlRules =[
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/default' => 'v1/default'],
        'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [

        ],
    ]
];


return ArrayHelper::merge(
    $urlRules,
    $account,
    $i18n,
    $location,
    $rbac,
    $assoc,
    $admin,
    $member,
    $epargne,
    $apps,
    $ads,
    $wallet,
    $loans,
    $salary,
    $business,
    $flashs
);

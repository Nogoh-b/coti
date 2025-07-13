<?php

namespace app\modules\v2\modules\wallet\controllers;

use \app\modules\v2\base\ParamAuth;
use yii\filters\AccessControl;
/**
 * Default controller for the `wallet` module
 */
class TransactionController extends \app\modules\v2\base\BaseActiveController
{
    
       /**
     * @var string the model classe name.
     */
    public $modelClass = 'app\modules\v2\modules\wallet\models\WalletTransaction';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => ParamAuth::className(),
            'optional' => [
            ]
        ];

        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'actions' => [
                        'view', 
                        'create'
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ],
                [
                    'actions' => [
                    ],
                    'allow' => true,
                    'roles' => ['?', '@'],
                ]

            ],
        ];
        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        $actions += [
            'profile' => [
                'class' => 'app\modules\v2\modules\rbac\controllers\actions\permission\profile\PermissionProfileAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
        return $actions;
    }

}

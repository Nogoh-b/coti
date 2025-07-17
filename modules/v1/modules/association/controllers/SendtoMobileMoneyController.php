<?php

namespace app\modules\v1\modules\association\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class SendToMobileMoneyController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\association\models\TransactionDepositToBank';
    
/**
 * 
 * @return array hcg
 *
 */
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
                        'validate',
                        'revoke',
                        'get-status'
                    ],
                        'allow' => true,
                        'roles' => ['@'], // Only Associations or Tontine
                        //'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => [
                        'validate',
                        'index',
                        'view',
                    ],
                        'allow' => true,
                        'roles' => ['@'], // Only Associations or Tontine
                        //'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => [
                    ],
                    'allow' => true,
                    'roles' => ['?'],
                ]
                    
            ],
        ];

                
        return $behaviors;
    }
    
    public function actions()
    {
        $actions = parent::actions();
        $actions += [
            'validate' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\sendToMobileMoney\ValidateSendToBankAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'revoke' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\sendToMobileMoney\RevokeSendToBankAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'get-status' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\sendToMobileMoney\GetSendToBankStatusAllAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        
        ];

        return $actions;
    }
}
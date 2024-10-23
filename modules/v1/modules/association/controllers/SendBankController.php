<?php

namespace app\modules\v1\modules\association\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class SendBankController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    //public $modelClass = 'app\modules\v1\modules\association\models\SendToBankStructure';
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
                    'actions' => 
                    //Only for current structure : If solde available
                        'create',
                        'validate',
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'view',
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ],
                [
                    'actions' => [
                        //'update',// if it is not already validate
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'index',
                        'stats-send-bank',
                        'check-before-send'
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                    ],
                    'allow' => true,
                    'roles' => ['?'],
                ]
        ];

        return $behaviors;
    }
    
    public function actions()
    {
        $actions = parent::actions();
        
        $actions += [
            'validate' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\sendtobank\ValidateSendToBankWithCodeAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'stats-send-bank' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\sendtobank\StatsSendBankAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-before-send' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\sendtobank\CheckBeforeInitSendAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
        
        return $actions;
    }
}
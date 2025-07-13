<?php

namespace app\modules\v2\modules\association\controllers;

use \app\modules\v2\base\ParamAuth;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;


class WantPayReceiveTontineController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v2\modules\association\models\WantToPayReceiveTontine';
    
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
                        'check-before-init',
                        'stats-pay-receive',
                        'view',
                        'payer-tontine',
                        'create',
                        'get'
                    ],
                        'allow' => true,
                        'roles' => ['@'], // Only Associations or Tontine
                ],
                [
                    'actions' => [
                        'index',
                        'view',
                        'stats-pay-receive',
                        'get'
                    ],
                        'allow' => true,
                        'roles' => ['@'], //Only admin
                        //'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => [
                        'index',
                        'validate-pay-receive',
                    ],
                        'allow' => true,
                        'roles' => ['@'], //Only admin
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
        $actions['index']['class'] = 'app\modules\v2\modules\association\controllers\actions\tontine\cotisation\IndexWantToReceiveAction';
        //$actions['create']['class'] = 'app\modules\v2\modules\association\controllers\actions\tontine\cotisation\CreateWantToReceiveAction';
 
        $actions += [
            'get' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'validate-pay-receive' => [
                'class' => 'app\modules\v2\modules\association\controllers\actions\tontine\cotisation\ValidateSendToReceiveAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-before-init' => [
                'class' => 'app\modules\v2\modules\association\controllers\actions\tontine\cotisation\CheckBeforeInitSendAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'stats-pay-receive' => [
                'class' => 'app\modules\v2\modules\association\controllers\actions\tontine\cotisation\StatsSendReceiveTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'payer-tontine' => [
                'class' => 'app\modules\v2\modules\association\controllers\actions\tontine\cotisation\PayerTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}
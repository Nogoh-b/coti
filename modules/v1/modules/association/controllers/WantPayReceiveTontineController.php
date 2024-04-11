<?php

namespace app\modules\v1\modules\association\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class PayReceiveTontineController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\association\models\WantToPayReceiveTontine';
    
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
                        'validate-pay-receive',
                        'check-before-init',
                        'view'
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'index',
                        'view',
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
                    
            ],
        ];

                
        return $behaviors;
    }
    
    public function actions()
    {
        $actions = parent::actions();
        
        $actions += [
            'validste-pay-receive' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\ValidateSendToReceiveAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-before-init' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\CheckBeforeInitSendAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}
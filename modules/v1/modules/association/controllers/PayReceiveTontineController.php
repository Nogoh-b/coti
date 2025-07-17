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
    public $modelClass = 'app\modules\v1\modules\association\models\PayerReceiveTontine';
    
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
                        'stats-pay-receive',
                        'view'
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'index',
                        'view',
                        'conflic-pay-receive'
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
            'stats-pay-receive' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\StatsSendReceiveTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'conflic-pay-receive' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\ConflicSendToReceiveAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}
<?php

namespace app\modules\v1\modules\epargne\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class EpargneController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\epargne\models\EpargneMember';
    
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
                        'create',
                        'desable',
                        'payer',
                        'check-status-payment',
                        'check-status-payment-all',
                        
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'validate',
                        'get-code-cash'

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
   public function beforeAction($action) {
        if(!parent::beforeAction($action)){
            return FALSE;
        }
        if($action->id=='create'){
            $createdBy= \Yii::$app->user->id;
            \Yii::$app->request->setBodyParams(['memberId'=>$createdBy]);
        }
        return true;
    }
    public function actions()
    {
        $actions = parent::actions();

        // disable the "delete" and "create" actions
        unset($actions['view'], $actions['index']);
        
        $actions += [

            'desable' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\epargne\DesableAction',
                'modelClass' => $this->modelClass
            ],
            'validate' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\epargne\ValidateAction',
                'modelClass' => $this->modelClass
            ],
            'get-code-cash' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\epargne\GetCodeCashAction',
                'modelClass' => $this->modelClass
            ],
            'payer' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\epargne\PayerEpargneAction',
                'modelClass' => $this->modelClass
            ],
            'check-status-payment' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\epargne\CheckStatusPaymentAction',
                'modelClass' => $this->modelClass
            ],
            'check-status-payment-all' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\epargne\CheckStatusPaymentAllAction',
                'modelClass' => $this->modelClass
            ],
        ];

        return $actions;
    }
}
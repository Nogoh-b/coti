<?php

namespace app\modules\v2\modules\salary\controllers;

use app\modules\v2\base\BaseActiveController;
use app\modules\v2\base\ParamAuth;
use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Default controller for the `salary` module
 */
class DefaultController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v2\modules\salary\models\TransactionDepositSalary';
    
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
                       
                        'get',
                        'check-status-salary'
                        
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'send-salary',
                        'set-base-salary',
                        'set-status',
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                        /*'roles' => ['updateRessource'],
                        'roleParams' => function() {
                            return ['author' => Tontines::findOne(['id' => \Yii::$app->request->get('id')])->associationId];
                        },*/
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
        unset($actions['update']);
        
        $actions += [
            'validate' => [
                'class' => 'app\modules\v2\modules\salary\controllers\actions\salary\ValideOtpLoansAction',
                'modelClass' => $this->modelClass
            ],
            'send-salary' => [
                'class' => 'app\modules\v2\modules\salary\controllers\actions\salary\SendSalaryAction',
                'modelClass' => $this->modelClass
            ],
            'check-status-salary' => [
                'class' => 'app\modules\v2\modules\salary\controllers\actions\salary\CheckStatusDisbursementSalaryAction',
                'modelClass' => $this->modelClass
            ],
            'set-base-salary' => [
                'class' => 'app\modules\v2\modules\salary\controllers\actions\salary\SetBaseSalaryAction',
                'modelClass' => $this->modelClass
            ],
            'get' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'set-status' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\ChangeStatusAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}
<?php

namespace app\modules\v1\modules\loans\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class DepositLoansController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\loans\models\TransactionDepositLoans';
    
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
                        'validate',
                        'get',
                        'check-status-loans' 
                        
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'send-loans',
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
    public function beforeAction($action) {
        if(!parent::beforeAction($action)){
            return FALSE;
        }
        if($action->id=='create'){
            $structureId= \Yii::$app->user->id;
            //\Yii::$app->request->setBodyParams(['associationId'=>$createdBy]);
        }
        return true;
    }
    public function actions()
    {
        $actions = parent::actions();
        //$actions['create']['class'] = 'app\modules\v1\modules\loans\controllers\actions\loans\SendLoansAction';
        // disable the "delete" and "create" actions
        unset($actions['update']);
        
        $actions += [
            'validate' => [
                'class' => 'app\modules\v1\modules\loans\controllers\actions\loans\ValideOtpLoansAction',
                'modelClass' => $this->modelClass
            ],
            'send-loans' => [
                'class' => 'app\modules\v1\modules\loans\controllers\actions\loans\SendLoansAction',
                'modelClass' => $this->modelClass
            ],
            'check-status-loans' => [
                'class' => 'app\modules\v1\modules\loans\controllers\actions\loans\CheckStatusDisbursementLoanAction',
                'modelClass' => $this->modelClass
            ],
            'get' => [
                'class' => 'app\modules\v1\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}
<?php

namespace app\modules\v1\modules\salary\controllers;

use app\modules\v1\base\ParamAuth;
use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Default controller for the `salary` module
 */
class DefaultController extends Controller
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\salary\models\TransactionDepositSalary';
    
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
                        'get',
                        'send-salary',
                        'set-base-salary'
                        
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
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
                'class' => 'app\modules\v1\modules\salary\controllers\actions\salary\ValideOtpLoansAction',
                'modelClass' => $this->modelClass
            ],
            'send-salary' => [
                'class' => 'app\modules\v1\modules\salary\controllers\actions\salary\SendSalaryAction',
                'modelClass' => $this->modelClass
            ],
            'set-base-salary' => [
                'class' => 'app\modules\v1\modules\salary\controllers\actions\salary\SetBaseSalaryAction',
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
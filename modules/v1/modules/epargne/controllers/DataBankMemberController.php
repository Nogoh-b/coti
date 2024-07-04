<?php

namespace app\modules\v1\modules\epargne\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class DataBankMemberController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\epargne\models\DataBankOperator';
    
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
                        'view',
                        'check-pin-access-bank',
                        'set-default-data'
                        
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'get'
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [ // Only it is for the current member connected
                        'update',
                        'delete',
                    ],
                    'allow' => true,
                    'roles' => ['@'],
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
            \Yii::$app->request->setBodyParams(['memberId'=>$createdBy]+ \Yii::$app->request->bodyParams);

        }
        return true;
    }
    public function actions()
    {
        $actions = parent::actions();        
       //$actions['delete']['class'] = 'app\modules\v1\modules\epargne\controllers\actions\document\DeleteAction';

        $actions += [

            'get' => [
                'class' => 'app\modules\v1\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-pin-access-bank' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\bank\CheckPinAccessBankAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'set-default-data' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\bank\SetDefaultDataBankAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ]
        ];

        return $actions;
    }
}
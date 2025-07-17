<?php

namespace app\modules\v1\modules\epargne\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class ProjetController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\epargne\models\ProjetEpargne';
    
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
                        'update',
                        'delete',
                        'view',
                        'epargne-transaction-limit'
                        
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
            'epargne-transaction-limit' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\projet\GetTransactionLimiteAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}
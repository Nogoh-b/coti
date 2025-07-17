<?php

namespace app\modules\v1\modules\association\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class DataFinanceProviderController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\association\models\DataSendToBankStructureProvider';
    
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
                        'create',
                        'view',
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'update',
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                        //'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => [
                        'validate-data-bank',
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                        //'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => [
                        'index',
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
        if($action->id=='update'){
            //$createdBy= \Yii::$app->user->id;
            \Yii::$app->request->setBodyParams(['status'=>0]+ \Yii::$app->request->bodyParams);
        }
        return true;
    }
    
    public function actions()
    {
        $actions = parent::actions();
        $actions['index']['class'] = 'app\modules\v1\modules\association\controllers\actions\databank\IndexProviderAction';

        $actions += [
            'get' => [
                'class' => 'app\modules\v1\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'validate-data-bank' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\databank\ValidateDataBankProviderAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}
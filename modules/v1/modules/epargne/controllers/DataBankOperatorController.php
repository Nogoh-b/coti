<?php

namespace app\modules\v1\modules\epargne\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;


class DataBankOperatorController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\epargne\models\BankOperator';
    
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
                        'update',
                        'delete',
                        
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
                        'index'
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ]
                    
            ],
        ];

                
        return $behaviors;
    }
   
    public function actions()
    {
        $actions = parent::actions();        
       $actions['index']['class'] = 'app\modules\v1\modules\epargne\controllers\actions\bank\IndexAction';

        $actions += [

            'get' => [
                'class' => 'app\modules\v1\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ]
        ];

        return $actions;
    }
}
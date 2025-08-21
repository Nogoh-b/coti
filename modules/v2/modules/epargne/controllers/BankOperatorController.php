<?php

namespace app\modules\v2\modules\epargne\controllers;

use \app\modules\v2\base\ParamAuth;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;


class BankOperatorController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v2\modules\epargne\models\BankOperator';
    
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
                'update-sold'                
                
            ]
        ];
        
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'actions' => [
                        'create',
                        'view',
                        'index',
                        'check-available-fund',
                        'set-active'
                        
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
                        'update',
                        'delete',
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ]
                ,
                [
                    'actions' => ['update-sold'],
                    'allow' => true,
                    'roles' => ['?', '@'],
                ]
                    
            ],
        ];

                
        return $behaviors;
    }
    
    public function actions()
    {
        $actions = parent::actions();        
        // $actions['index']['class'] = 'app\modules\v2\modules\epargne\controllers\actions\bank\IndexAction';

        $actions += [

            'get' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],

            'set-active' => [
                'class' => 'app\modules\v2\modules\epargne\controllers\actions\bank\SetActiveBankOperatorAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],

            'check-available-fund' => [
                'class' => 'app\modules\v2\modules\epargne\controllers\actions\bank\CheckAvailableFundAction',
                'modelClass' => $this->modelClass,
            ],
            'update-sold' => [
                'class' => 'app\modules\v2\modules\epargne\controllers\actions\bank\UpdateSoldAction',
                'modelClass' => $this->modelClass,
            ]
        ];

        return $actions;
    }
}
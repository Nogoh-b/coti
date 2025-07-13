<?php

namespace app\modules\v2\modules\account\controllers;

use app\modules\v2\modules\rbac\models\AuthItem;
use Yii;
use \app\modules\v2\base\ParamAuth;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;
use yii\filters\auth\HttpBearerAuth;

class UserDeleteController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v2\modules\account\models\DeletedAccountUser';
    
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

                    ],
                        'allow' => true,
                        'roles' => ["@"],
                ],
                [
                    'actions' => [
                        'index',
                        'is-send',
                        
                    ],
                        'allow' => true,
                        //'roles' => [AuthItem::RULE_ADMIN],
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

        // disable the "delete" and "create" actions
        unset($actions['delete'],$actions['update']);
        
        $actions += [
            
            'is-send' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\delete\IsSendDeleteAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ]
        ];

        return $actions;
    }
}

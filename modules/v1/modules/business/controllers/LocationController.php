<?php

namespace app\modules\v1\modules\business\controllers;

use app\modules\v1\base\BaseActiveController;
use app\modules\v1\base\ParamAuth;
use yii\filters\AccessControl;

/**
 * Default controller for the `business` module
 */
class LocationController extends BaseActiveController
{
   /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\business\models\LocationProductSend';
    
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
                        'get'
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'create',
                        'update',
                        'add-member',
                        'desable-member',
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
                    'roles' => ['?','@'],
                ]
                    
            ],
        ];

                
        return $behaviors;
    }
    
    public function actions()
    {
        $actions = parent::actions();
        // disable the "delete" and "create" actions        
        $actions += [
            'get' => [
                'class' => 'app\modules\v1\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'add-member' => [
                'class' => 'app\modules\v1\modules\business\controllers\actions\location\AddMemberAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'desable-member' => [
                'class' => 'app\modules\v1\modules\business\controllers\actions\location\DesableMemberAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
    
}

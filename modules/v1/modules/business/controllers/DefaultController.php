<?php

namespace app\modules\v1\modules\business\controllers;

use app\modules\v1\base\BaseActiveController;
use app\modules\v1\base\ParamAuth;
use yii\filters\AccessControl;

/**
 * Default controller for the `business` module
 */
class DefaultController extends BaseActiveController
{
   /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\business\models\MemberValidatorProduct';
    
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
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'create',
                        'validate-request',
                        'send-request'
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
        unset($actions['index']);
        
        $actions += [
            'validate-request' => [
                'class' => 'app\modules\v1\modules\business\controllers\actions\validation\ValidatePaymentGoldAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'send-request' => [
                'class' => 'app\modules\v1\modules\business\controllers\actions\validation\SendValidateRequestPaymentGoldAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
    
}

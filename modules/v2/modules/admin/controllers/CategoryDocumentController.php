<?php

namespace app\modules\v2\modules\admin\controllers;


use \app\modules\v2\base\ParamAuth;
use app\modules\v2\modules\rbac\models\AuthItem;
use yii\filters\AccessControl;
use app\modules\v2\base\BaseActiveController;

/**
 * Default controller for the `admin` module
 */
class CategoryDocumentController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v2\modules\admin\models\CategoryDocument';
    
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
                'index',
            ]
        ];
        
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'actions' => [
                        'get',
                        'create',
                        'update',
                        'view'
                    ],
                        'allow' => true,
                        'roles' => ['@'],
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
                        'index',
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

        $actions += [
            'get' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass
            ],
        ];

        return $actions;
    }
}

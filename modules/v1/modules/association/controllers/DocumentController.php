<?php

namespace app\modules\v1\modules\association\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;
use app\modules\v1\modules\association\models\Associations;


class DocumentController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\association\models\AssociationDocuments';
    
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
                        'delete',
                        'get-type',
                        'update',
                        
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'desable',
                        'validate',
                        'get-type-one'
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
            //\Yii::$app->request->setBodyParams(['associationId'=>$createdBy]);
        }
        return true;
    }
    public function actions()
    {
        $actions = parent::actions();

        // disable the "delete" and "create" actions
        unset($actions['view'], $actions['index']);
        
       $actions['delete']['class'] = 'app\modules\v1\modules\association\controllers\actions\document\DeleteAction';

        $actions += [
            'desable' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\document\DesableAction',
                'modelClass' => $this->modelClass
            ],
            'validate' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\document\ValidateAction',
                'modelClass' => $this->modelClass
            ],
            'get-type' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\document\GetTypeDocumentAction',
                'modelClass' => $this->modelClass
            ],
            'get-type-one' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\document\GetTypeDocumentOneAction',
                'modelClass' => $this->modelClass
            ],
        ];

        return $actions;
    }
}
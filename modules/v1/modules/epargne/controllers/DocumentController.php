<?php

namespace app\modules\v1\modules\epargne\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;
use app\modules\v1\modules\epargne\models\DocumentEpargne;


class DocumentController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\epargne\models\DocumentEpargne';
    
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
                        'send',
                        'get-type'
                        
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'desable',
                        'validate'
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
            \Yii::$app->request->setBodyParams(['memberId'=>$createdBy]);
        }
        return true;
    }
    public function actions()
    {
        $actions = parent::actions();

        // disable the "delete" and "create" actions
        unset($actions['view'], $actions['index']);
        
       $actions['delete']['class'] = 'app\modules\v1\modules\epargne\controllers\actions\document\DeleteAction';

        $actions += [

            'desable' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\document\DesableAction',
                'modelClass' => $this->modelClass
            ],
            'send' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\document\SendDocumentAction',
                'modelClass' => $this->modelClass
            ],
            'get-type' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\document\GetTypeDocumentAction',
                'modelClass' => $this->modelClass
            ],
            'validate' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\document\ValidateAction',
                'modelClass' => $this->modelClass
            ],
        ];

        return $actions;
    }
}
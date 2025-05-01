<?php

namespace app\modules\v1\modules\i18n\controllers;

use app\modules\v1\modules\rbac\models\AuthItem;
use Yii;
use \app\modules\v1\base\ParamAuth;
use yii\filters\AccessControl;
use app\modules\v1\modules\i18n\models\SourceMessage;

class SourceMessageController extends \app\modules\v1\base\BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\i18n\models\SourceMessage';
    /**
     * @var string the scenario used for updating a model.
     */
    //public $updateScenario = User::SCENARIO_UPDATE;
    /**
     * @var string the scenario used for creating a model.
     */
    //public $createScenario = User::SCENARIO_CREATE;
    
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
            //'only' => ['logout'],
            'rules' => [
                [
                    'actions' => ['index', 'view', 'create', 'update', 'copy', 'delete','un-set'],
                        'allow' => true,
                        'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => [],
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

        // disable the "view" action
        unset($actions['view'] ,$actions['create']);
        
        $actions += [
           'copy' => [
                'class' => 'app\modules\v1\modules\i18n\controllers\actions\SourceMessage\CopyAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
           'un-set' => [
                'class' => 'app\modules\v1\modules\i18n\controllers\actions\SourceMessage\UnSetTranslateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],

             
             
            
            //...
        ];
       
        
        return $actions;
    }
    
    public function dataFilter()
    {
        return  [
            'class' => 'yii\data\ActiveDataFilter',
            'searchModel' => function () {
                return (new \yii\base\DynamicModel(['id' => null, 'category' => null, 'message' => null]))
                  ->addRule('id', 'integer')
                   ->addRule('category', 'trim')
                    ->addRule('message', 'string');
           },
        ];
    }
   /* public function actionCopy(){

        $AllRelationToTranslate=SourceMessage::AllRealtionToTranslate;
        
        foreach ($AllRelationToTranslate as $relation) {
                SourceMessage::find()->copyAllDataToTranslate($relation);
        }
    }*/
}

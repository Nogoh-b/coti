<?php

namespace app\modules\v1\modules\association\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\member\models\Parrainage;
use app\modules\v1\modules\member\models\Personne;

class MemberController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\association\models\AssociationMembers';
    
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
                        'update-member',
                        'create'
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
    public function beforeAction($action) {
        if(!parent::beforeAction($action)){
            return FALSE;
        }
        if($action->id=='create'){
            $createdBy= \Yii::$app->user->id;
            if(isset($_GET['codeParrain']) AND isset($_GET['codeStructure']) AND Personne::findOne(['code'=>$_GET['codeParrain']])!=null){  
                \Yii::$app->request->setBodyParams(['codeParrain'=>$_GET['codeParrain']]);
                $model= Associations::findOne(['code'=>$_GET['codeStructure']]) ;
            }else{
                $model= Associations::findOne(['code'=>\Yii::$app->request->bodyParams['code']]) ;
            }
           if($model != null){
                if(isset(\Yii::$app->request->bodyParams['memberId']) ){
                    if(Parrainage::ifFiol($createdBy,\Yii::$app->request->bodyParams['memberId'])){
                         \Yii::$app->request->setBodyParams(['memberId'=>\Yii::$app->request->bodyParams['memberId'],'associationId'=>$model->id]);

                    }else{
                        return false;
                    }
                }else{
                    \Yii::$app->request->setBodyParams(['memberId'=>$createdBy,'associationId'=>$model->id]);

                }
           }else{
            return FALSE;
           }
           
        }
        return true;
    }
    public function actions()
    {
        $actions = parent::actions();

        // disable the "delete" and "create" actions
        unset($actions['view'], $actions['index']);
        
        $actions += [
            'update-member' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\UpdateMemberAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}
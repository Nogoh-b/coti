<?php

namespace app\modules\v2\modules\member\controllers;


use app\modules\v2\base\BaseActiveController;
use app\modules\v2\base\ParamAuth;
use yii\filters\AccessControl;
/**
 * Default controller for the `member` module
 */
class ParrainController extends BaseActiveController
{

    
     /**
    * @var string the model classe name. 
    */
   public $modelClass = 'app\modules\v2\modules\member\models\Parrainage';
   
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
            \Yii::$app->request->setBodyParams(['memberParrainId'=>$createdBy]+ \Yii::$app->request->bodyParams);
        }
        return true;
    }
    public function actions(){
       $actions = parent::actions();
       
       $actions += [
          
       ];

       return $actions;
   }

}

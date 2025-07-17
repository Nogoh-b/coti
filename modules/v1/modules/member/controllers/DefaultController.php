<?php

namespace app\modules\v1\modules\member\controllers;


use app\modules\v1\base\BaseActiveController;
use app\modules\v1\base\ParamAuth;
use yii\filters\AccessControl;
/**
 * Default controller for the `member` module
 */
class DefaultController extends BaseActiveController
{

    
     /**
    * @var string the model classe name. 
    */
   public $modelClass = 'app\modules\v1\modules\member\models\Personne';
   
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
                       'get',
                       'transaction-tontine',
                       'transaction-structure',
                       'transaction-fiol-tontine',
                       'update'
                      ],
                          'allow' => true,
                          'roles' => ['@'],
                  ],
                  [
                      'actions' => [
                        'set-code',
                        'view',
                        'stats',
                      ],
                          'allow' => true,
                          'roles' => ['@'],
                  ],
                  [
                      'actions' => [
                        'index',
                        'search'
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
      
    public function actions(){
       $actions = parent::actions();
       $actions['view']['class'] = 'app\modules\v1\modules\member\controllers\actions\ViewAction';
       $actions['index']['class'] = 'app\modules\v1\modules\member\controllers\actions\IndexAction';
       
       $actions += [
           'get' => [
               'class' => 'app\modules\v1\modules\account\controllers\actions\GetAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'transaction-tontine' => [
               'class' => 'app\modules\v1\modules\member\controllers\actions\TransactionAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'transaction-structure' => [
               'class' => 'app\modules\v1\modules\member\controllers\actions\TransactionStructureAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'transaction-fiol-tontine' => [
               'class' => 'app\modules\v1\modules\member\controllers\actions\TransactionFiolAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'set-code' => [
               'class' => 'app\modules\v1\modules\member\controllers\actions\SetCodeAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'stats' => [
               'class' => 'app\modules\v1\modules\member\controllers\actions\StatsAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'search' => [
               'class' => 'app\modules\v1\modules\member\controllers\actions\SearchAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ]
       ];

       return $actions;
   }

}

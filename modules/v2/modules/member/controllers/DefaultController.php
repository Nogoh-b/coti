<?php

namespace app\modules\v2\modules\member\controllers;


use app\modules\v2\base\BaseActiveController;
use app\modules\v2\base\ParamAuth;
use yii\filters\AccessControl;
/**
 * Default controller for the `member` module
 */
class DefaultController extends BaseActiveController
{

    
     /**
    * @var string the model classe name. 
    */
   public $modelClass = 'app\modules\v2\modules\member\models\Personne';
   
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
                 'kyc_upload'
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
                       'update',
                       'validate-customer',
                        // KYC actions
                        'kyc_index',
                        'kyc-sync-coti-core',
                        'kyc_view',
                        'kyc_validate',
                        'kyc_refuse',
                        'kyc_pending',
                        'kyc_validated',
                        'kyc_refused',
                        'kyc-stats',                        
                        'kyc-list',
                        'kyc-sync',
                        'validate-account-epargne',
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
                  ],
                [
                    'actions' => ['kyc_upload'],
                    'allow' => true,
                    'roles' => ['?','@'],
                ]
                      
              ],
          ];
   
                  
          return $behaviors;
      }
      
    public function actions(){
       $actions = parent::actions();
       $actions['view']['class'] = 'app\modules\v2\modules\member\controllers\actions\ViewAction';
       $actions['index']['class'] = 'app\modules\v2\modules\member\controllers\actions\IndexAction';
       
       $actions += [
           'get' => [
               'class' => 'app\modules\v2\modules\account\controllers\actions\GetAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'transaction-tontine' => [
               'class' => 'app\modules\v2\modules\member\controllers\actions\TransactionAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
            'validate-customer' => [
               'class' => 'app\modules\v2\modules\member\controllers\actions\ValidateCustomerAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'transaction-structure' => [
               'class' => 'app\modules\v2\modules\member\controllers\actions\TransactionStructureAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'transaction-fiol-tontine' => [
               'class' => 'app\modules\v2\modules\member\controllers\actions\TransactionFiolAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'set-code' => [
               'class' => 'app\modules\v2\modules\member\controllers\actions\SetCodeAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'stats' => [
               'class' => 'app\modules\v2\modules\member\controllers\actions\StatsAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'search' => [
               'class' => 'app\modules\v2\modules\member\controllers\actions\SearchAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],

                       // KYC actions integrated
            'kyc_index' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\IndexAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
            'kyc_view' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\ViewAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
            'kyc_upload' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\UploadAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
            'kyc_validate' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\ValidateAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
            'kyc_refuse' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\RefuseAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
            'kyc_pending' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\PendingAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
            'kyc_validated' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\ValidatedAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
            'kyc_refused' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\RefusedAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],

            'kyc-stats' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\KycStatsAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
            'kyc-list' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\PendingListAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],      

            'validate-account-epargne' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\epargne\ValidateAccountAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],   
            'kyc-sync' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\KycSyncAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],                           
            'kyc-sync-coti-core' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\KycSyncCotiCoreAction',
                'modelClass' => 'app\modules\v2\modules\member\models\DocumentKyc',
            ],
       ];

       return $actions;
   }

}

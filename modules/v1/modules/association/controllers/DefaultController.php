<?php

namespace app\modules\v1\modules\association\controllers;

use app\modules\v1\base\BaseActiveController;
use app\modules\v1\base\ParamAuth;
use yii\filters\AccessControl;

/**
 * Default controller for the `association` module
 */
class DefaultController extends BaseActiveController
{   /**
    * @var string the model classe name. 
    */
   public $modelClass = 'app\modules\v1\modules\association\models\Associations';
   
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
               'view',
               'get',
               'search'
           ]
       ];
       
       $behaviors['access'] = [
           'class' => AccessControl::className(),
           'rules' => [
            [
                'actions' => [
                    'set-validate-auto-member',
                    'visibility',
                    'members',
                    'project-close-user',
                    'export-member',
                     'get-all-transactions-structure'
                ],
                    'allow' => true,
                    'roles' => ['@'],
            ],
               [
                   'actions' => [
                    'pending',
                    'validate',
                    'commission-structure',
                    'commission-structure-limit',
                    'commission-all',
                    'commission-all-limit',
                    'send-to-banck-stats',
                    'send-to-banck-transaction'
                   ],
                       'allow' => true,
                       'roles' => ['@'],
               ],
               [
                   'actions' => [
                    'update',
                   ],
                       'allow' => true,
                       'roles' => ['@'],
                       /*'roles' => ['updateRessource'],
                       'roleParams' => function() {
                           return ['author' => \Yii::$app->request->get('id')];
                       },*/
               ],
               [
                   'actions' => [
                    'get',
                    'view',
                    'search',
                    'data-bank'
                    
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
       $actions['view']['class'] = 'app\modules\v1\modules\association\controllers\actions\ViewAction';
       $actions['index']['class'] = 'app\modules\v1\modules\association\controllers\actions\IndexAction';

       $actions += [
           'get' => [
               'class' => 'app\modules\v1\modules\account\controllers\actions\GetAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'validate' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\ValidateAssociationAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'export-member' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\ExportMembersAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'visibility' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\visibilityAssociationAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'set-validate-auto-member' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\SetValidateMemberAutoAssociationAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'pending' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\IndexPendingAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'members' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\GetMembreAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'search' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\SearchAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'commission-structure' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\commission\CommissionStructureAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'commission-structure-limit' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\commission\CommissionStructureLimitAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'commission-all' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\commission\CommissionAllAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'commission-all-limit' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\commission\CommissionAllLimitAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'project-close-user' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\ProjectCloseUserAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           
           'send-to-banck-transaction' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\stats\TransactionStructureSendBankAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'send-to-banck-stats' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\stats\StatsStructureSendBankAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'data-bank' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\databank\GetDataBankAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
           'get-all-transactions-structure' => [
               'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\GetAllTransactionStructuresAction',
               'modelClass' => $this->modelClass,
               'checkAccess' => [$this, 'checkAccess'],
           ],
       ];

       return $actions;
   }
}

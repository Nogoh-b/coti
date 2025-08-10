<?php

namespace app\modules\v1\modules\location\controllers;


use \app\modules\v1\base\ParamAuth;

use app\modules\v1\modules\rbac\models\AuthItem;
use yii\filters\AccessControl;
//use yii\rest\CreateAction;


/**
 * `Regions` implémente un ensemble de servives d'accès à la ressource `Region` décrite ici [[app\modules\v1\modules\v1\location\models\Region]];
 * 
 * Cet ensemble offre des services d'accès à la ressource `Region` :
 * 
 * 
 * - `create` 
 * - `...` 
 */
class RegionController extends \app\modules\v1\base\BaseActiveController
{
     /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\location\models\Region';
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
            'optional' => ['index', 'view']
        ];
        
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            //'only' => ['logout'],
            'rules' => [
                [
                    'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => ['index', 'view'],
                    'allow' => true,
                    'roles' => ['?', '@'],
                ]
                    
            ],
        ];
   
        return $behaviors;
    }
    
    public function actions()
    {
        $actions = parent::actions();

        $actions += [
            /*'login' => [
                'class' => 'app\modules\v1\modules\v1\controllers\Actions\user\LoginAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
             * 
             */
            
            //...
        ];

        return $actions;
    }
}

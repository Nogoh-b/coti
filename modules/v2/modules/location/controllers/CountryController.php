<?php

namespace app\modules\v2\modules\location\controllers;


use \app\modules\v2\base\ParamAuth;
use app\modules\v2\modules\rbac\models\AuthItem;
use yii\filters\AccessControl;
//use yii\rest\IndexAction;


/**
 * `countries` implémente un ensemble de servives d'accès à la ressource `country` décrite ici [[app\modules\v2\modules\v2\location\models\country]];
 * 
 * Cet ensemble offre des services d'accès à la ressource user :
 * 
 * 
 * - `location/country/` [[\app\modules\v2\modules\v2\location\controllers\Actions\country\LoginAction]]
 * - `...` 
 */
class CountryController extends \app\modules\v2\base\BaseActiveController
{
     /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v2\modules\location\models\Country';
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
            'optional' => ['index', 'view','get','districts','search-districts']
        ];
        
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            //'only' => ['logout'],
            'rules' => [
                [
                    'actions' => ['map'],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => ['index', 'view','get','districts','search-districts'],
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
            'get' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass
            ],
            'districts' => [
                'class' => 'app\modules\v2\modules\location\controllers\actions\country\DistrictAction',
                'modelClass' => $this->modelClass
            ],
            'search-districts' => [
                'class' => 'app\modules\v2\modules\location\controllers\actions\country\SearchDistrictAction',
                'modelClass' => $this->modelClass
            ],
            'map' => [
                'class' => 'app\modules\v2\modules\location\controllers\actions\country\MapAction',
                'modelClass' => $this->modelClass
            ],
        ];

        return $actions;
    }
    
}

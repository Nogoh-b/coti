<?php

namespace app\modules\v2\modules\i18n\controllers;

use app\modules\v2\modules\rbac\models\AuthItem;
use Yii;
use \app\modules\v2\base\ParamAuth;
use yii\filters\AccessControl;

class MessageController extends \app\modules\v2\base\BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v2\modules\i18n\models\Message';
    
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
                    'actions' => ['index', 'view', 'create','delete', 'update','generate','set-message' ],
                        'allow' => true,
                        'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => [ ],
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
        unset($actions['view'], $actions['index'], $actions['update'], $actions['create'], $actions['delete']);
        
        $actions += [
            'generate' => [
                'class' => 'app\modules\v2\modules\i18n\controllers\actions\message\GenerateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'set-message' => [
                'class' => 'app\modules\v2\modules\i18n\controllers\actions\message\SetMessageAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ]
        ];
        
        return $actions;
    }
}

<?php

namespace app\modules\v1\modules\association\controllers;

use \app\modules\v1\base\ParamAuth;
use yii\filters\AccessControl;

class DocumentTontineController extends \app\modules\v1\base\BaseActiveController
{
     /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\association\models\DocumentTontine';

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
                        'delete',
                        'add'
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
    public function actions()
    {
        $actions = parent::actions();

        $actions += [
            'add' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\document\AddAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}

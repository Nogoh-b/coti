<?php

namespace app\modules\v1\modules\apps\controllers;

use yii\filters\AccessControl;
use \app\modules\v1\base\ParamAuth;

/**
 * Default controller for the `institutions` module
 */
class DefaultController extends \app\modules\v1\base\BaseActiveController
{
    /**
     * @var string the model classe name.
     */
    public $modelClass = 'app\modules\v1\modules\apps\models\AppInfo';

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
                'info',
                'index',
            ]
        ];

        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'actions' => ['update','create'],
                    'allow' => true,
                    'roles' => ['@'], //admin
                ],
                [
                    'actions' => [
                        'info',
                        'index'
                    ],
                    'allow' => true,
                    'roles' => ['?', '@'], //Tout le monde
                ]
            ],
        ];


        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();

        $actions += [
            'info' => [
                'class' => 'app\modules\v1\modules\apps\controllers\actions\AppInfoAction',
                'modelClass' => $this->modelClass
            ]
        ];

        return $actions;
    }
}

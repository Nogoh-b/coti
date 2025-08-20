<?php

namespace app\modules\v1\modules\association\controllers;

use yii\filters\AccessControl;
use \app\modules\v1\base\ParamAuth;
use app\modules\v1\modules\association\models\TontineAutoPay;
use app\modules\v1\base\BaseActiveController;

class TontineAutoPayController  extends BaseActiveController
{
    public $modelClass = TontineAutoPay::class;

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Auth par token/param (même pattern que tes autres contrôleurs)
        $behaviors['authenticator'] = [
            'class' => ParamAuth::className(),
            'optional' => [
                // si certaines actions doivent être accessibles sans auth, mets-les ici
                // ex: 'options'
            ],
        ];

        // ACL (même style que le sample fourni)
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'actions' => [
                        // CRUD génériques si activés
                        'get',
                        'create',
                        // actions spécifiques à l’autopay
                        'add',
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'update',
                        'view',
                        'close-step',
                        'delete',
                        // actions spécifiques
                        'activate',
                        'deactivate',
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'index',
                        'view',
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ],
                [
                    'actions' => [
                        // actions publiques si tu en as (ex: 'options')
                    ],
                    'allow' => true,
                    'roles' => ['?'],
                ],
            ],
        ];

        return $behaviors;
    }

    /*public function verbs()
    {
        $verbs = parent::verbs();
        // verrouille les méthodes HTTP sur nos endpoints custom
        $verbs['add']        = ['POST', 'OPTIONS'];
        $verbs['activate']   = ['POST', 'OPTIONS'];
        $verbs['deactivate'] = ['POST', 'OPTIONS'];
        return $verbs;
    }*/

    public function actions()
    {
        $actions = parent::actions();

        $actions['index'] = [
            'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay\IndexAction',
            'modelClass' => $this->modelClass,
        ];
        $actions['view'] = [
            'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay\ViewAction',
            'modelClass' => $this->modelClass,
        ];
        $actions['create'] = [
            'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay\CreateAction',
            'modelClass' => $this->modelClass,
        ];
        // Map des actions custom (extends \app\modules\v1\base\BaseAction)
        $actions['add']= [
            'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay\AddAction',
            'modelClass' => $this->modelClass,
        ];
        $actions['activate'] = [
            'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay\ActivateAction',
            'modelClass' => $this->modelClass,
        ];
        $actions['deactivate'] = [
            'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay\DeactivateAction',
            'modelClass' => $this->modelClass,
        ];

        return $actions;
    }
}

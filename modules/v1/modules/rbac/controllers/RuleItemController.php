<?php

namespace app\modules\v1\modules\rbac\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\modules\rbac\models\AuthItem;
use yii\filters\AccessControl;

class RuleItemController  extends \app\modules\v1\base\BaseActiveController
{
    /**
     * @var string the model classe name.
     */
    public $modelClass = 'app\modules\v1\modules\rbac\models\AuthItem';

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
                        //'update', 'view', 'delete', 'create', 'index'

                        'auth-item',
                        'set-auth-item',
                        'index'
                    ],
                    'allow' => true,
                    'roles' => [AuthItem::RULE_ADMIN],
                ],
                [
                    'actions' => [
                    ],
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
            'auth-item' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\item\AuthItemAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'set-auth-item' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\item\SetAuthItemAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
        return $actions;
    }

}

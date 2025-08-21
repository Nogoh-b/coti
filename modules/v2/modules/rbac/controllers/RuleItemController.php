<?php

namespace app\modules\v2\modules\rbac\controllers;

use \app\modules\v2\base\ParamAuth;
use app\modules\v2\modules\rbac\models\AuthItem;
use yii\filters\AccessControl;

class RuleItemController  extends \app\modules\v2\base\BaseActiveController
{
    /**
     * @var string the model classe name.
     */
    public $modelClass = 'app\modules\v2\modules\rbac\models\AuthItem';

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
                        'index'
                    ],
                    'allow' => true,
                    'roles' => [AuthItem::RULE_SUP_ADMIN],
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
                'class' => 'app\modules\v2\modules\rbac\controllers\actions\item\AuthItemAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
        return $actions;
    }

}

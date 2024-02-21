<?php

namespace app\modules\v1\modules\rbac\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\modules\rbac\models\AuthItem;
use app\modules\v1\modules\rbac\models\AuthRule;
use yii\filters\AccessControl;

class PermissionController  extends \app\modules\v1\base\BaseActiveController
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

                        'collaboration',
                        'document',
                    ],
                    'allow' => true,
                    'roles' => [AuthItem::RULE_PERSONN],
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
            'document' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\docs\PermissionDocumentAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
        return $actions;
    }

}

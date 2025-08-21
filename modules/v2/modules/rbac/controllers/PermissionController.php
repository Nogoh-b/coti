<?php

namespace app\modules\v2\modules\rbac\controllers;

use \app\modules\v2\base\ParamAuth;
use app\modules\v2\modules\rbac\models\AuthItem;
use app\modules\v2\modules\rbac\models\AuthRule;
use yii\filters\AccessControl;

class PermissionController  extends \app\modules\v2\base\BaseActiveController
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
                        'profile',
                        'document',
                        'image',
                        'user'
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
            'profile' => [
                'class' => 'app\modules\v2\modules\rbac\controllers\actions\permission\profile\PermissionProfileAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'document' => [
                'class' => 'app\modules\v2\modules\rbac\controllers\actions\permission\profile\PermissionDocumentAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'image' => [
                'class' => 'app\modules\v2\modules\rbac\controllers\actions\permission\profile\PermissionImageAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'user' => [
                'class' => 'app\modules\v2\modules\rbac\controllers\actions\permission\profile\PermissionUserDataAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
        return $actions;
    }

}

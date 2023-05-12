<?php

namespace app\modules\v1\modules\rbac\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\modules\rbac\models\AuthItem;
use yii\filters\AccessControl;

class RuleProfileController  extends \app\modules\v1\base\BaseActiveController
{
    /**
     * @var string the model classe name.
     */
    public $modelClass = 'app\modules\v1\modules\rbac\models\RuleProfile';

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
                        'update-rule',
                        'disable-rule',
                        'create',
                    ],
                    'allow' => true,
                    'roles' => ['updateContact'],
                    'roleParams' => function() {
                        return ['profile_id' => \Yii::$app->request->post('profile_id'),'profile_type'=>\Yii::$app->request->post('profile_type')];
                    },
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
        $actions['view']['class'] = 'app\modules\v1\modules\posts\controllers\actions\post\ViewAction';
        $actions += [
            'update-rule' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\rule\UpdateRuleAction',
                'modelClass' => $this->modelClass
            ],
            'disable-rule' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\rule\DisableRuleAction',
                'modelClass' => $this->modelClass
            ],
        ];
        return $actions;
    }
}

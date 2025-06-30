<?php

namespace app\modules\v1\modules\epargne\controllers;

use yii\rest\Controller;
use app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;

class DocumentController extends BaseActiveController
{
    /**
     * @var string the model class name
     */
    public $modelClass = 'app\modules\v1\modules\epargne\models\DocumentKycSavingAccount';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        // Auth via token
        $behaviors['authenticator'] = [ 'class' => ParamAuth::class ];
        // Access control
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'actions' => [
                        'pending', 'validated', 'saving-account',
                        'view', 'create', 'index', 'upload', 'validate', 'refuse', 'stats'
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ],
            ],
        ];
        return $behaviors;
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        // disable default CRUD index/update/delete
        $actions = parent::actions();
        unset($actions['index'], $actions['update'], $actions['create'], $actions['delete']);

        return array_merge($actions, [
            'pending' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ListPendingAction',
            ],
            'index' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ListPendingAction',
            ],
            'rejected' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ListPendingAction',
            ],
            'validated' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ListValidatedAction',
            ],
            'saving-account' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ListPendingAction',
                'modelClass' => 'app\modules\v1\modules\epargne\models\Personne',
            ],
            'view' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ViewAction',
            ],
            'create' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\CreateAction',
            ],
            'upload' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\CreateAction',
            ],
            'validate' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ValidateAction',
            ],
            'refuse' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\RefuseAction',
            ],
            'stats' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\StatsAction',
            ],
        ]);
    }
}


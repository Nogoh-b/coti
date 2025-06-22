<?php

namespace app\modules\v1\modules\epargne\controllers;

use yii\rest\Controller;
use app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;

class DocumentKycSavingAccountController extends BaseActiveController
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
                        'pending', 'validated', 'list-customers',
                        'view', 'create', 'upload', 'validate', 'refuse', 'stats'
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
            'validated' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ListValidatedAction',
            ],
            'list-customers' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ListCustomersPendingAction',
                'modelClass' => 'app\modules\v1\modules\epargne\models\Personne',
            ],
            'view' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\ViewAction',
            ],
            'create' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\CreateAction',
            ],
            'upload' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account\UploadAction',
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


<?php

namespace app\modules\v2\modules\member\controllers;

use app\modules\v2\base\ParamAuth;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;

class KycController extends BaseActiveController
{
    /**
     * @var string the DocumentKyc ActiveRecord class (in member module)
     */
    public $modelClass = 'app\modules\v2\modules\member\models\DocumentKyc'; 

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Auth via token parameter
        $behaviors['authenticator'] = [
            'class' => ParamAuth::class,
        ];
        // Access control: all endpoints require authentication
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'actions' => [
                        'index','view','upload','validate','refuse',
                        'pending','validated','refused'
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
        $actions = parent::actions();

        // disable default REST actions to use custom ones
        unset(
            $actions['index'],
            $actions['view'],
            $actions['create'],
            $actions['update'],
            $actions['delete']
        );

        return array_merge($actions, [
            // List KYC documents for an account
            'index'     => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\IndexAction',
                'modelClass' => $this->modelClass,
            ],
            // View a specific KYC document
            'view'      => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\ViewAction',
                'modelClass' => $this->modelClass,
            ],
            // Upload a KYC document
            'upload'    => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\UploadAction',
                'modelClass' => $this->modelClass,
            ],
            // Validate a KYC document
            'validate'  => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\ValidateAction',
                'modelClass' => $this->modelClass,
            ],
            // Refuse a KYC document
            'refuse'    => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\RefuseAction',
                'modelClass' => $this->modelClass,
            ],
            // List pending documents
            'pending'   => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\PendingAction',
                'modelClass' => $this->modelClass,
            ],
            // List validated documents
            'validated' => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\ValidatedAction',
                'modelClass' => $this->modelClass,
            ],
            // List refused documents
            'refused'   => [
                'class'      => 'app\modules\v2\modules\member\controllers\actions\kyc\RefusedAction',
                'modelClass' => $this->modelClass,
            ],
        ]);
    }
}

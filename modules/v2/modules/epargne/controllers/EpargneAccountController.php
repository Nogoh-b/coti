<?php

namespace app\modules\v2\modules\epargne\controllers;

use app\modules\v2\base\ParamAuth;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;

class EpargneAccountController extends BaseActiveController
{
    /**
     * @var string the model class name
     */
    public $modelClass = 'app\modules\v2\modules\epargne\models\EpargneAccount';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Auth via token
        $behaviors['authenticator'] = [
            'class' => ParamAuth::class,
          'optional' => [
            'update-code-cash'                
            ]
        ];

        // Access control
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    // Publicly accessible read actions (require token)
                    'actions' => ['index','view', 'view-account', 'balance', 'activity', 'summary','summary-account', 'inactives', 'check-available-fund', 'check-partner','check-commercial'],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
                [
                    // Authenticated write actions
                    'actions' => ['create',  'view-account', 'update','disable', 'enable'],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
                [
                    'actions' => ['update-code-cash'],
                    'allow' => true,
                    'roles' => ['?'],
                ]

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
        // disable default CRUD actions
        unset(
            $actions['index'],
            $actions['view'],
            $actions['create'],
            $actions['update'],
            $actions['delete']
        );

        return array_merge($actions, [
            'index'     => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\ListAccountsAction',
                'modelClass' => $this->modelClass,
            ],
            'view-account'      => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\ViewAccountAction',
                'modelClass' => $this->modelClass,
            ],
            'create'    => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\CreateAccountAction',
                'modelClass' => $this->modelClass,
            ],
            'update'    => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\UpdateAccountAction',
                'modelClass' => $this->modelClass,
            ],
            'disable'   => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\DisableAccountAction',
                'modelClass' => $this->modelClass,
            ],
            'enable'    => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\EnableAccountAction',
                'modelClass' => $this->modelClass,
            ],
            'inactives' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\ListInactiveAccountsAction',
                'modelClass' => $this->modelClass,
            ],
            'balance'   => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\BalanceAction',
                'modelClass' => $this->modelClass,
            ],
            'activity'  => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\ActivityAction',
                'modelClass' => $this->modelClass,
            ],
            'summary'   => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\SummaryAction',
                'modelClass' => $this->modelClass,
            ],
            'summary-account'   => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\SummaryAccountAction',
                'modelClass' => $this->modelClass,
            ],

            'update-code-cash'   => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\UpdateCodeCash',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],

            ]
            
            ,
            
            'check-partner'   => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\CheckPartner',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],

            ],              
            'check-commercial'   => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\accounts\CheckCommercial',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],

            ],            
            'check-available-fund'   => [
                'class' => 'app\modules\v2\modules\epargne\controllers\actions\bank\CheckAvailableFundAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],

            ],
        ]);
    }
}

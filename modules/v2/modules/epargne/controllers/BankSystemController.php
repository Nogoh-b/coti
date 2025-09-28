<?php
namespace app\modules\v2\modules\epargne\controllers;

use app\modules\v2\base\ParamAuth;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;

class BankSystemController extends BaseActiveController
{
    /**
     * @var string the model class name
     */
    public $modelClass = 'app\modules\v2\modules\epargne\models\BankSystem';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class'    => ParamAuth::className(),
            'optional' => [],
        ];

        // Access control
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'actions' => ['create', 'update', 'disable', 'enable','list-customers','request-link-existing-account','validate-linked-account', 'request-list','get-customer', 'check-customer-email'],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
                [
                    'actions' => ['index', 'view', 'inactives'],
                    'allow'   => true,
                    'roles'   => ['?', '@'],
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

        // disable default actions to use custom ones
        unset(
            $actions['index'],
            $actions['view'],
            $actions['create'],
            $actions['update'],
            $actions['delete']
        );

        return array_merge($actions, [
            // List active banks
            'index' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\ListBanksAction',
                'modelClass' => $this->modelClass,
            ],
            // View bank details
            'view' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\ViewBankAction',
                'modelClass' => $this->modelClass,
            ],
            // Create a new bank
            'create' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\CreateBankAction',
                'modelClass' => $this->modelClass,
            ],
            // Update a bank
            'update' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\UpdateBankAction',
                'modelClass' => $this->modelClass,
            ],
            // Disable a bank
            'disable' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\DisableBankAction',
                'modelClass' => $this->modelClass,
            ],
            // Enable a bank
            'enable' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\EnableBankAction',
                'modelClass' => $this->modelClass,
            ],
            // List disabled banks
            'inactives' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\ListDisabledBanksAction',
                'modelClass' => $this->modelClass,
            ],
            'request-link-existing-account' => [
                'class'  => 'app\modules\v2\modules\epargne\controllers\actions\banks\RequestLinkExistingAccountAction',
                'modelClass' => $this->modelClass,
            ],
            'request-list' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\ListPendingBankLinksAction',
                'modelClass' => $this->modelClass,
            ],
            'validate-linked-account' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\ValidateLinkedAccountAction',
                'modelClass' => $this->modelClass,
            ],
            'list-customers' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\ListCustomersAction',
                'modelClass' => $this->modelClass,
            ],
            'get-customer' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\GetCustomerAction',
                'modelClass' => $this->modelClass,
            ],
            'check-customer-email' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\banks\CheckCustomerEmailAction',
                'modelClass' => $this->modelClass,
            ],
        ]);
    }
}

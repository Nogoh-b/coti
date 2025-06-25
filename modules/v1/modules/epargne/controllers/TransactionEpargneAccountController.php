<?php
namespace app\modules\v1\modules\epargne\controllers;

use app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;

class TransactionEpargneAccountController extends BaseActiveController
{
    /**
     * Nous n'utilisons pas de modèle local, les actions appellent le Core
     */
    public $modelClass = 'app\modules\v1\modules\epargne\models\EpargneAccount';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Auth via token
        $behaviors['authenticator'] = [
            'class' => ParamAuth::class,
        ];

        // Contrôle d'accès
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'actions' => [
                        'deposit-cash','withdraw-cash','deposit-cheque',
                        'momo-deposit','om-deposit','credit-interest',
                        'e-wallet-deposit','e-wallet-withdrawal','internal-transfer',
                        'index','momo','om','wallet-deposit','wallet-withdrawal','view', 'transactions-account',
                        'transactions-account-om','transactions-account-momo', 'transactions-om', 'transactions-momo'
                    ],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
            ],
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        // Désactiver CRUD standard
        unset(
            $actions['index'],
            $actions['view'],
            $actions['create'],
            $actions['update'],
            $actions['delete']
        );

        return array_merge($actions, [
            'transactions-account' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\AccountTransactionsAction',
            ],
            'transactions-account-om' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\AccountTransactionsOmAction',
            ],
            'transactions-account-momo' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\AccountTransactionsMomoAction',
            ],
            'transactions-om' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\ListTransactionsOMAction',
            ],
            'transactions-momo' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\ListTransactionsMomoAction',
            ],

            'index' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\ListTransactionsAction',
            ],
            'momo-deposit' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\MomoDepositAction',
            ],
            'om-deposit' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\OmDepositAction',
            ],
            'wallet-deposit' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\ListWalletDepositAction',
            ],
            'wallet-withdrawal' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\ListWalletWithdrawalAction',
            ],
            'view' => [
                'modelClass' => $this->modelClass,
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\transactions\ViewTransactionAction',
            ],
        ]);
    }
}
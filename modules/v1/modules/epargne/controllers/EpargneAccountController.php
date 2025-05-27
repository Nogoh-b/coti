<?php
namespace app\modules\v1\modules\epargne\controllers;

use app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;

class EpargneAccountController extends BaseActiveController
{
    public $modelClass = 'app\modules\v1\modules\epargne\models\EpargneAccount';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = ['class' => ParamAuth::class];
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'actions' => ['create','disable','enable'],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
                [
                    'actions' => ['index','view','balance','activity','summary','inactives'],
                    'allow'   => true,
                    'roles'   => ['?','@'],
                ],
            ],
        ];
        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        // On ajoute nos actions custom (les stubs générés dans controllers/actions/accounts)
        unset($actions['delete']);
        $actions += [
            'disable'  => ['class' => 'app\modules\v1\modules\epargne\controllers\actions\accounts\DisableAccountAction','modelClass'=>$this->modelClass],
            'enable'   => ['class' => 'app\modules\v1\modules\epargne\controllers\actions\accounts\EnableAccountAction','modelClass'=>$this->modelClass],
            'inactives'=> ['class' => 'app\modules\v1\modules\epargne\controllers\actions\accounts\ListInactiveAccountsAction','modelClass'=>$this->modelClass],
            'balance'  => ['class' => 'app\modules\v1\modules\epargne\controllers\actions\accounts\BalanceAction','modelClass'=>$this->modelClass],
            'activity' => ['class' => 'app\modules\v1\modules\epargne\controllers\actions\accounts\ActivityAction','modelClass'=>$this->modelClass],
            'summary'  => ['class' => 'app\modules\v1\modules\epargne\controllers\actions\accounts\SummaryAction','modelClass'=>$this->modelClass],
        ];
        return $actions;
    }
}

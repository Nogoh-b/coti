<?php
namespace app\modules\v1\modules\epargne\controllers;

use app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use yii\filters\AccessControl;

class TransactionEpargneController extends BaseActiveController
{
    public $modelClass = 'app\modules\v1\modules\epargne\models\TransactionEpargneAccount';

    public function behaviors()
    {
        $b = parent::behaviors();
        $b['authenticator'] = ['class'=>ParamAuth::class];
        $b['access'] = [
            'class'=>AccessControl::class,
            'rules'=>[['actions'=>['create','disable'],'allow'=>true,'roles'=>['@']],['allow'=>true,'roles'=>['?','@']]],
        ];
        return $b;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['delete']);
        $actions += [
            'disable'    => ['class'=>'app\modules\v1\modules\epargne\controllers\actions\transactions\DisableTransactionAction','modelClass'=>$this->modelClass],
            'account'    => ['class'=>'app\modules\v1\modules\epargne\controllers\actions\transactions\AccountTransactionsAction','modelClass'=>$this->modelClass],
            'member'     => ['class'=>'app\modules\v1\modules\epargne\controllers\actions\transactions\MemberTransactionsAction','modelClass'=>$this->modelClass],
            'search'     => ['class'=>'app\modules\v1\modules\epargne\controllers\actions\transactions\SearchTransactionsAction','modelClass'=>$this->modelClass],
            'transfer'   => ['class'=>'app\modules\v1\modules\epargne\controllers\actions\transactions\TransferAction','modelClass'=>$this->modelClass],
        ];
        return $actions;
    }
}

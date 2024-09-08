<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\components\StringManager;
use Yii;
use app\modules\v1\modules\association\models\WantToPayReceiveTontine;
use app\modules\v1\modules\loans\models\TransactionDepositLoans;

class SendLoansAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        // validate 
        $model = new TransactionDepositLoans();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate() and $model->save())
        {
            $model->token = StringManager::setToken();
            return  $model->sendLoans(); 
        }
         
        $this->serverError();
    }
}

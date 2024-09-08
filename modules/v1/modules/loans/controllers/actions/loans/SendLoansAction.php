<?php

namespace app\modules\v1\modules\loans\controllers\actions\loans;

use app\components\StringManager;
use app\modules\v1\modules\association\models\MemberProjet;
use Yii;
use app\modules\v1\modules\loans\models\TransactionDepositLoans;

class SendLoansAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        // validate 
        $model = new TransactionDepositLoans();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        $model->token = StringManager::setToken();
        if(!MemberProjet::ifMember($model->memberId,$model->projectId) OR TransactionDepositLoans::ifCurrentLoansDeposit($model->memberId) OR $model->structure->getSoldeLoans() < $model->amount){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : It have loans current !');
        }
        if ($model->validate() and $model->save())
        {
            return $model;
        }
         
        $model->errors;
    }
}

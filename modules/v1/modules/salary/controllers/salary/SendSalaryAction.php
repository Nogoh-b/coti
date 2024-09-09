<?php

namespace app\modules\v1\modules\loans\controllers\actions\loans;

use app\components\StringManager;
use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\association\models\MemberProjet;
use Yii;
use app\modules\v1\modules\salary\models\TransactionDepositSalary;

class SendSalaryAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        // validate 
        $model = new TransactionDepositSalary();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        //return TransactionDepositLoans::getTokenDisbursementTest();

        $model->token = (string)StringManager::setToken();
        if(!AssociationMembers::getModel($model->memberId,Yii::$app->user->id) ){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Member does not member in this structure!');
        }
        
        if($model->structure->getSoldeLoans() < $model->amount){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');
        }
        /*if($model->project->totalAmount < $model->amount){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Amount can not grandtess than main amount loans !');
        }*/
        if ($model->validate() and $model->save())
        {
            return $model;
        }
       return  $model->errors;
    }
}

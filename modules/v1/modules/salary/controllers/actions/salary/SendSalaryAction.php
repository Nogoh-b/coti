<?php

namespace app\modules\v1\modules\salary\controllers\actions\salary;

use app\components\StringManager;
use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\loans\models\Commission;
use Yii;
use app\modules\v1\modules\salary\models\TransactionDepositSalary;

class SendSalaryAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        // validate 
        $model = new TransactionDepositSalary();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');

        $model->token = (string)StringManager::setToken();
        if(AssociationMembers::getModel($model->memberId,Yii::$app->user->id) == null){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Member does not member in this structure!');
        }
        $model->structureId = Yii::$app->user->id;
        $amount= $model->amount + Commission::COMMISSION_EXTERN;
        if($model->structure->getSoldeLoans() < $amount){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');
        }
        /*if($model->dataBankMemberId == $model->member->dataBankOperators){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');
        }*/
        if ($model->validate() and $model->save())
        {
            return $model;
        }
       return  $model->errors;
    }
}

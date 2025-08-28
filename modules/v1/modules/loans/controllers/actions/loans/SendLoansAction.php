<?php

namespace app\modules\v1\modules\loans\controllers\actions\loans;

use app\components\StringManager;
use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\loans\models\Commission;
use Yii;
use app\modules\v1\modules\loans\models\TransactionDepositLoans;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\association\models\Associations;

class SendLoansAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        // validate 
        $model = new TransactionDepositLoans();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        $model->token = (string)StringManager::setToken();
        /*$member = Personne::findOne($model->memberId);
        $association = Associations::findOne(Yii::$app->user->id);

        return $association->personneInBankSystems[0]['number_saving_account'];*/
        if(MemberProjet::findOne(['memberId'=>$model->memberId,'projetId'=>(integer)$model->projectId,'status'=>1])==null) {
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Member does not member in this project!');
        }
        /*if($model->amount > TransactionDepositLoans::MAX_SEND_LOANS ){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : amount can not more than 30 000 !');
        }*/
        if(TransactionDepositLoans::ifCurrentLoansDeposit($model->memberId) !=null ){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : This member have loans current !');
        }
        $amount= $model->amount + Commission::COMMISSION_EXTERN;
        if($model->structure->getSoldeLoans() < $amount){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');
        }
        if($model->project->totalAmount < $model->amount){
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Amount can not grandtess than main amount loans !');
        }

        if ($model->validate() and $model->save())
        {
            return $model;
        }
         
       return  $model->errors;
    }
}

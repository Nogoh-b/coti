<?php

namespace app\modules\v1\modules\association\controllers\actions\sendToMobileMoney;

use Yii; 
use app\modules\v1\modules\association\models\TransactionDepositToBank;

class RevokeSendToBankAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        // validate 
        $data = TransactionDepositToBank::findOne(['statusSendTobank'=>0,'token'=>$id]);
        if($data != NULL){
            
            if($data->structure->getSoldeLoans() < $data->amount){
                return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');
            }
            if($data->amount > TransactionDepositToBank::MAX_AMOUNT_REFUND_MOBILE){
                return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Amount can not grandtess than main amount to full tranfert  !');
            }
             $data->statusSendTobank = 2;
             return $data->save();
        }

        return  $this->notFound("This item  doesn't exist or it is already validate ". $id );
    }
}

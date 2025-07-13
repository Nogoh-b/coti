<?php

namespace app\modules\v2\modules\association\controllers\actions\sendToMobileMoney;

use Yii; 
use app\modules\v2\modules\association\models\TransactionDepositToBank;

class ValidateSendToBankWithCodeAction extends \app\modules\v2\base\BaseAction
{
    public function run($code)
    {
        // validate 
        $data = TransactionDepositToBank::findOne(['pinAccess'=>$code]);
        if($data != NULL){
            
            if($data->structure->getSoldeLoans() < $data->amount){
                return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');
            }
            if($data->amount > TransactionDepositToBank::MAX_AMOUNT_REFUND_MOBILE){
                return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Amount can not grandtess than main amount to full tranfert  !');
            }
            return $data->validateSendToBankWithCode();
        }

        return  $this->notFound("This item  doesn't exist ". $code );
    }
}

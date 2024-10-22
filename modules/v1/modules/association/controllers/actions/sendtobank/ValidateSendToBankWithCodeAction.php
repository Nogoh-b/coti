<?php

namespace app\modules\v1\modules\association\controllers\actions\sendtobank;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;
use app\modules\v1\modules\association\models\SendToBankStructure;
use app\modules\v1\modules\association\models\TransactionDepositToBank;

class ValidateSendToBankWithCodeAction extends \app\modules\v1\base\BaseAction
{
    public function run($code)
    {
        // validate 
        $data = TransactionDepositToBank::findOne(['pinAccess'=>$code]);
        if($data != NULL){
            
            if($data->structure->getSoldeLoans() < $data->amount){
                return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');
            }
            if($data->amount > 500000){
                return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Amount can not grandtess than main amount to full tranfert  !');
            }
            return $data->validateSendToBankWithCode();
        }

        return  $this->notFound("This item  doesn't exist ". $code );
    }
}

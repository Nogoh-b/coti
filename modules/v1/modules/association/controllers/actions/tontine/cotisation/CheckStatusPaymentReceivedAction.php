<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\PayerReceiveTontine;

class CheckStatusPaymentReceivedAction extends \app\modules\v1\base\BaseAction
{
    public function run($paymentCode)
    {
         $modelPayment =  PayerReceiveTontine::findOne(['paymentCode'=>$paymentCode]);
        if($modelPayment != null){
            return $modelPayment->checkStatusPayment($paymentCode); 
        }else{return $this->notFound("This Token or code cash doesn't exist");
            
        }
    }
}

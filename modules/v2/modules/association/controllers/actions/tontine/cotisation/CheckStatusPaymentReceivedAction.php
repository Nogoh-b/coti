<?php

namespace app\modules\v2\modules\association\controllers\actions;

use app\modules\v2\modules\association\models\PayerReceiveTontine;

class CheckStatusPaymentReceivedAction extends \app\modules\v2\base\BaseAction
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

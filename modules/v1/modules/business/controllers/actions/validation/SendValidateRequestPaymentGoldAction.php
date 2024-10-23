<?php

namespace app\modules\v1\modules\business\controllers\actions\validation;

use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class SendValidateRequestPaymentGoldAction extends \app\modules\v1\base\BaseAction
{
    public function run($paymentCode)
    {
         $modelPayment =  PayerTontine::findOne(['paymentCode'=>$paymentCode]);
        if($modelPayment != null AND $modelPayment->status == PayerTontine::PAYMENT_STATUS_SUCCESS){
            return $modelPayment->setStatusProductAllReadyUsed(); 
        }else{
            return $this->notFound("This payment Not found or Expired or Pending waiting validation !");
        }
    }
}

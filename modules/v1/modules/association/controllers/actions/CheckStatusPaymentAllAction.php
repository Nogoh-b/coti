<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\Tontines;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class CheckStatusPaymentAllAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
         $modelPayments =  PayerTontine::find()->where(['status'=>PayerTontine::PAYMENT_STATUS_PENDING])->all();
         if($modelPayments == null){
             return $this->notFound("Payment pendding doesn't exist");
         }
         foreach ($modelPayments as $value):
              $value->checkStatusPayment($value->paymentCode);
         endforeach;

         return true;
        
    }
}

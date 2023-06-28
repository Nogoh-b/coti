<?php

namespace app\modules\v1\modules\epargne\controllers\actions\epargne;

use app\modules\v1\modules\epargne\models\PayerEpargne;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class CheckStatusPaymentAllAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
         $modelPayments =  PayerEpargne::find()->where(['status'=>PayerEpargne::PAYMENT_STATUS_PENDING])->all();
         if($modelPayments == null){
             return $this->notFound("Payment pendding doesn't exist");
         }
         foreach ($modelPayments as $value):
              $value->checkStatusPayment($value->paymentCode);
         endforeach;

         return true;
        
    }
}

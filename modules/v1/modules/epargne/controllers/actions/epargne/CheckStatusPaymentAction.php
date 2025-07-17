<?php

namespace app\modules\v1\modules\epargne\controllers\actions\epargne;

use app\modules\v1\modules\epargne\models\PayerEpargne;
use Yii;
use linslin\yii2\curl;

class CheckStatusPaymentAction extends \app\modules\v1\base\BaseAction
{
    public function run($paymentCode)
    {
         $modelPayment =  PayerEpargne::findOne(['paymentCode'=>$paymentCode]);
        if($modelPayment != null){
            return $modelPayment->checkStatusPayment($paymentCode); 
        }else{
            return $this->notFound("This Token or code cash doesn't exist");
        }
    }
}

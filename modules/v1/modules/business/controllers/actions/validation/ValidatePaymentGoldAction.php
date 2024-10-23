<?php

namespace app\modules\v1\modules\business\controllers\actions\validation;

use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class ValidatePaymentGoldAction extends \app\modules\v1\base\BaseAction
{
    public function run($code)
    {
         $modelPayment =  PayerTontine::findOne(['validateCode'=>$code]);
        if($modelPayment != null AND $modelPayment->status == PayerTontine::PAYMENT_STATUS_SUCCESS AND $modelPayment->statusProduct ==PayerTontine::VALIDATE_STATUS_PENDING ){
            return $modelPayment->validateTransactionReadyUsed(); 
        }else{return $this->notFound("This Token or payment doesn't exist or Used");
            
        }
    }
}

<?php

namespace app\modules\v1\modules\business\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class SendValidatePaymentGoldAction extends \app\modules\v1\base\BaseAction
{
    public function run($code)
    {
         $modelPayment =  PayerTontine::findOne(['validateCode'=>$code]);
        if($modelPayment != null){
            return $modelPayment->validateTransactionReadyUsed(); 
        }else{return $this->notFound("This Token or code cash doesn't exist");
            
        }
    }
}

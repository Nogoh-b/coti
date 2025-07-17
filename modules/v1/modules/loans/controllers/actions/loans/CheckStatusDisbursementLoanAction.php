<?php

namespace app\modules\v1\modules\loans\controllers\actions\loans;

use app\modules\v1\modules\association\models\PayerReceiveTontine;
use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\Tontines;
use app\modules\v1\modules\loans\models\TransactionDepositLoans;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class CheckStatusDisbursementLoanAction extends \app\modules\v1\base\BaseAction
{
    public function run($paymentCode)
    {
         $modelPayment =  TransactionDepositLoans::find()->where(['paymentCode'=>$paymentCode])->orWhere(['token'=>$paymentCode])->one();
        if($modelPayment != null){
            return $modelPayment->checkStatusPayment($modelPayment->token); 
        }else{return $this->notFound("This Token or code cash doesn't exist");
            
        }
    }
}

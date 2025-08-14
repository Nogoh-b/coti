<?php

namespace app\modules\v2\modules\salary\controllers\actions\salary;

use app\modules\v2\modules\loans\models\TransactionDepositLoans;
use app\modules\v2\modules\salary\models\TransactionDepositSalary;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class CheckStatusDisbursementSalaryAction extends \app\modules\v2\base\BaseAction
{
    public function run($paymentCode)
    {
         $modelPayment =  TransactionDepositSalary::find()->where(['paymentCode'=>$paymentCode])->orWhere(['token'=>$paymentCode])->one();
        if($modelPayment != null){
            return $modelPayment->checkStatusPayment($modelPayment->token); 
        }else{return $this->notFound("This Token or code cash doesn't exist");
            
        }
    }
}

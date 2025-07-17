<?php

namespace app\modules\v1\modules\salary\controllers\actions\salary;

use app\modules\v1\modules\loans\models\TransactionDepositLoans;
use Yii;

class ValideOtpLoansAction extends \app\modules\v1\base\BaseAction
{
    public function run($pin,$id) 
    {
        /*@var $model Model*/
        $model = TransactionDepositLoans::findOne(['id'=>$id,'OtpToken'=>$pin,'status'=>0]);
        
        if($model=== null){
            return $this->notFound("Token cannot be blank or invalid.");
        }
        $model->status = 1 ;
        $model->OtpToken = NULL ;
        
        return  $model->save(false);
    }
      
}
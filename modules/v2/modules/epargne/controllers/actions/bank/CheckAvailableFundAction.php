<?php

namespace app\modules\v2\modules\epargne\controllers\actions\bank;

use app\modules\v2\modules\epargne\models\BankOperator;
use Yii;

class CheckAvailableFundAction extends \app\modules\v2\base\BaseAction
{
    
    public function run($amount) 
    {
        // return (int)$amount;
        return  BankOperator::getProviderhasSufisantFund((int)$amount);
    }
      
    
}
<?php

namespace app\modules\v1\modules\association\controllers\actions\sendToMobileMoney;

use Yii; 
use app\modules\v1\modules\association\models\TransactionDepositToBank;

class SendToBankStatusAction extends \app\modules\v1\base\BaseAction
{
    public function run($status)
    {
       return $this->PrepareDataProvider(TransactionDepositToBank::find()->where(['status'=>$status]))->orderBy("createdAt DESC");

    }
}

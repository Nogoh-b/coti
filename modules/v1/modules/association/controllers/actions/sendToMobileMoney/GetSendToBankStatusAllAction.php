<?php

namespace app\modules\v1\modules\association\controllers\actions\sendToMobileMoney;

use app\modules\v1\modules\association\models\TransactionDepositToBank;
use Yii; 

class GetSendToBankStatusAllAction extends \app\modules\v1\base\BaseAction
{
    public function run($status)
    {

       return $this->PrepareDataProvider(TransactionDepositToBank::find()->where(['statusSendTobank'=>$status])->orderBy("createdAt DESC"));

    }
}

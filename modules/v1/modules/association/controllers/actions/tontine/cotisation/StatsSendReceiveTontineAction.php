<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use Yii;
use app\modules\v1\modules\association\models\PayerTontine;

class StatsSendReceiveTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        if(isset($_GET['id'])){
            return PayerTontine::statsGlobalSendReceiveTontine($_GET['id']);
        }
        return PayerTontine::statsGlobalSendReceiveTontine();
        
    }
}

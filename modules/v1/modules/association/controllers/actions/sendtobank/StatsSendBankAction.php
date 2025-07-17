<?php

namespace app\modules\v1\modules\association\controllers\actions\sendtobank;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;
use app\modules\v1\modules\association\models\PayerTontine;

class StatsSendBankAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        return PayerTontine::statsGlobalSendBank();
    }
}

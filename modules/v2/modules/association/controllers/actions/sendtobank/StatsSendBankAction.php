<?php

namespace app\modules\v2\modules\association\controllers\actions\sendtobank;

use Yii;
use app\modules\v2\modules\admin\models\CategoryDocument;
use app\modules\v2\modules\association\models\PayerTontine;

class StatsSendBankAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        return PayerTontine::statsGlobalSendBank();
    }
}

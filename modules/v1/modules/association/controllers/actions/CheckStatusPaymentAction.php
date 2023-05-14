<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\Tontines;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class CheckStatusPaymentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        return true;
    }
}

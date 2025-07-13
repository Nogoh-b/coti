<?php

namespace app\modules\v2\modules\association\controllers\actions\commission;

use app\modules\v2\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class CommissionAllLimitAction extends \app\modules\v2\base\BaseAction
{
    public function run($date_start_recent,$date_end_recent)
    {
        return PayerTontine::CommissionsMcotiDataLimit(null,$date_start_recent,$date_end_recent);
    }
}

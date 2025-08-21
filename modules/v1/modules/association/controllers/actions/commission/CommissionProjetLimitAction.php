<?php

namespace app\modules\v1\modules\association\controllers\actions\commission;

use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class CommissionProjetLimitAction extends \app\modules\v1\base\BaseAction
{
    public function run($id,$date_start_recent,$date_end_recent)
    {
        return PayerTontine::CommissionsMcotiDataLimit($id,$date_start_recent,$date_end_recent);
    }
}

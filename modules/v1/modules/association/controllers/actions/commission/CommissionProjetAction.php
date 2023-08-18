<?php

namespace app\modules\v1\modules\association\controllers\actions\commission;

use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class CommissionProjetAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        return PayerTontine::CommissionsMcoti($id);
    }
}

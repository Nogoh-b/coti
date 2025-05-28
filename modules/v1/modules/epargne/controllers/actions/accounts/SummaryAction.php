<?php

namespace app\modules\v1\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;
/**
 * SummaryAction returns a summary of the account (e.g., balance, total deposits).
 */
class SummaryAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Account not found: $id");
        }
        // TODO: implement getSummary() in model
        return $model->getSummary();
    }
}
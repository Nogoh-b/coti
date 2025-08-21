<?php

namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\rest\Action;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;

/**
 * ViewBankAction returns details of a single bank.
 */
class ViewBankAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['idbank_system' => $id, 'status' => 1]);
        if (!$model) {
            throw new NotFoundHttpException("Bank not found: $id");
        }
        return $model;
    }
}

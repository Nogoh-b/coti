<?php

namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\rest\Action;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;


/**
 * UpdateBankAction updates an existing bank record.
 */
class UpdateBankAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['idbank_system' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Bank not found: $id");
        }
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        if ($model->save()) {
            return $model;
        }
        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to update the bank for unknown reasons.');
        }
        return $model;
    }
}


<?php
namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\rest\Action;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;

class EnableBankAction extends Action
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['idbank_system' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Bank not found: $id");
        }
        $model->status = 1;
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to enable the bank for unknown reasons.');
    }
}

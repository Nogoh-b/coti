<?php
namespace app\modules\v1\modules\epargne\controllers\actions\banks;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\rest\Action;

class DisableBankAction extends Action
{
    public function run($id)
    {
        return [];
        $model = $this->modelClass::findOne($id);
        
        if (!$model) {
            throw new NotFoundHttpException("Bank not found");
        }

        $model->status = 0; // 0 pour désactivé
        
        if ($model->save() === false) {
            throw new ServerErrorHttpException('Failed to disable bank');
        }

        return $model;
    }
}
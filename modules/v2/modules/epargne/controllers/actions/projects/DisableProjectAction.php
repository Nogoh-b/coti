<?php

namespace app\modules\v1\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\ProjetEpargne;
/**
 * DisableProjectAction marks a project as inactive.
 */
class DisableProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        $model->status = 0;
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to disable the project for unknown reasons.');
    }
}


<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
/**
 * EnableProjectAction reactivates a previously disabled project.
 */
class EnableProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if ($model->status != ProjetEpargne::STATUS_COMPLETED) {
            throw new NotFoundHttpException("Project en cours ou en attente de paiement: $id");
        }
        $model->status = ProjetEpargne::STATUS_INIT;
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to enable the project for unknown reasons.');
    }
}


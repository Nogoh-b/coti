<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
use app\modules\v2\modules\epargne\models\StepSavingProject;
/**
 * DisableProjectAction marks a project as inactive.
 */
class DisableProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if ($model->status == ProjetEpargne::STATUS_COMPLETED) {
            throw new NotFoundHttpException("Project terminer : $id");
        }
        $model->status = ProjetEpargne::STATUS_COMPLETED;
        $currentStep =  $model->getCurrentStep();
        if(!$currentStep){
            throw new NotFoundHttpException("Aucune étape en cours pour ce projet : $id");
        }
        $currentStep->status = StepSavingProject::STATUS_CANCELED;
        $currentStep->save(false, ['status']);
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to disable the project for unknown reasons.');
    }
}


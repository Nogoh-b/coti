<?php

namespace app\modules\v1\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\ProjetEpargne;

/**
 * ProjectTransactionsAction lists transactions of a project.
 */
class ProjectTransactionsAction extends BaseAction
{
    public function run($id)
    {
        $project = ProjetEpargne::findOne(['id' => $id]);
        if (!$project) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        $query = $project->getPayerEpargnes();
        return $this->prepareDataProvider($query);
    }
}
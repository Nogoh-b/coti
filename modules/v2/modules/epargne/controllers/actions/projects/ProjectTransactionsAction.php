<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
/**
 * ProjectTransactionsAction lists transactions of a project.
 */
class ProjectTransactionsAction extends BaseAction
{
    public function run($id)
    {
        $txService = new EpargneTransactionService();
        return $txService;
        return Yii::$app->id;
        $project = ProjetEpargne::findOne(['id' => $id]);
        if (!$project) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        $query = $project->getPayerEpargnes();
        return $this->prepareDataProvider($query);
    }
}
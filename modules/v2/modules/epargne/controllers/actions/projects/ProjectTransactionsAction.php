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
        $project = ProjetEpargne::findOne(['id' => $id]);

        if (!$project) {
            throw new NotFoundHttpException("Project not found: $id");
        }

        if (empty($project->member->personneInBankSystems)) {
            throw new NotFoundHttpException("Vous n'avez pas de compte épargne: $id");
        }
        return  $project->getTransactions();

        $result;
    }
}

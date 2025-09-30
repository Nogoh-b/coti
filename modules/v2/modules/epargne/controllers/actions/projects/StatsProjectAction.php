<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
/**
 * StatusProjectAction returns project progression metrics.
 */
class StatsProjectAction extends BaseAction
{
    public function run()
    {
        $personneId = Yii::$app->request->queryParams['memberId'] ?? null;
        $projetId = Yii::$app->request->queryParams['projetId'] ?? null;
        $step_saving_project = Yii::$app->request->queryParams['step_saving_project'] ?? null;
        return ProjetEpargne::getStats(null,$personneId,$projetId,$step_saving_project);
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        return $model; // includes computed fields like solde_disponible, targetAmount fileciteturn23file0
    }
}

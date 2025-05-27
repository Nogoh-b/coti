<?php

namespace app\modules\v1\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\ProjetEpargne;
/**
 * ListDisabledProjectsAction lists projects marked as inactive.
 */
class ListDisabledProjectsAction extends BaseAction
{
    public function run()
    {
        $query = $this->modelClass::find()
            ->where(['status' => 0]);
        return $this->prepareDataProvider($query);
    }
}

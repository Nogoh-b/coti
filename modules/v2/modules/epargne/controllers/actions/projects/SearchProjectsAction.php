<?php

namespace app\modules\v1\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\ProjetEpargne;

/**
 * SearchProjectsAction filters projects by name or code.
 */
class SearchProjectsAction extends BaseAction
{
    public function run($q = null)
    {
        $query = $this->modelClass::find();
        if ($q !== null) {
            $query->andWhere(['or', ['like', 'name', $q], ['like', 'code', $q]]);
        }
        return $this->prepareDataProvider($query);
    }
}


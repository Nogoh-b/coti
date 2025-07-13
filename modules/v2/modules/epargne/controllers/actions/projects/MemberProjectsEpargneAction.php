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
class MemberProjectsEpargneAction extends BaseAction
{
    public function run($memberId)
    {
        $query = $this->modelClass::find()
            ->where(['memberId' => $memberId, 'status' => 1]);
        return $this->prepareDataProvider($query);
    }
}


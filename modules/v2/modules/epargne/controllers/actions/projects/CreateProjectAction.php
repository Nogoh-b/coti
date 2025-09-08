<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
/**
 * CreateProjectAction handles creation of a new project.
 */
class CreateProjectAction extends BaseAction
{
    public function run()
    {
        $model = new ProjetEpargne();
        $params = Yii::$app->getRequest()->post();
        $model->load($params, '');

        if ($model->save()) {
            return $model;
        }

        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to create the project for unknown reasons.');
        }

        return $model;
    }
}



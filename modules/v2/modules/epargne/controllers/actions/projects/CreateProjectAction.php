<?php

namespace app\modules\v1\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\ProjetEpargne;
/**
 * CreateProjectAction handles creation of a new project.
 */
class CreateProjectAction extends BaseAction
{
    public function run()
    {
        $model = new $this->modelClass();
        $params = Yii::$app->getRequest()->getBodyParams();
        if (empty($params)) {
            $params = Yii::$app->getRequest()->post();
        }
        $form = $model->formName();
        if (isset($params[$form])) {
            $model->load($params, $form);
        } else {
            $model->load($params, '');
        }
        if ($model->save()) {
            Yii::$app->getResponse()->setStatusCode(201);
            return $model;
        }
        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to create the project for unknown reasons.');
        }
        return $model;
    }
}


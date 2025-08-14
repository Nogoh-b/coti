<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
/**
 * UpdateProjectAction updates an existing project record.
 */
class UpdateProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Project not found: $id");
        }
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
            return $model;
        }
        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to update the project for unknown reasons.');
        }
        return $model;
    }
}


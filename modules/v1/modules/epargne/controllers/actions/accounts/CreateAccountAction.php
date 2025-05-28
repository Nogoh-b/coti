<?php

namespace app\modules\v1\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;
/**
 * CreateAccountAction handles creation of a new savings account.
 */
class CreateAccountAction extends BaseAction
{
    public function run()
    {
        $model = new $this->modelClass();
        $params = Yii::$app->request->getBodyParams();
        if (empty($params)) {
            $params = Yii::$app->request->post();
        }
        $form = $model->formName();
        if (isset($params[$form])) {
            $model->load($params, $form);
        } else {
            $model->load($params, '');
        }
        if ($model->save()) {
            Yii::$app->response->setStatusCode(201);
            return $model;
        }
        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to create the account for unknown reasons.');
        }
        return $model;
    }
}


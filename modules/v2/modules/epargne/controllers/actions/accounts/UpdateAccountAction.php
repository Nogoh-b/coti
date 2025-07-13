<?php

namespace app\modules\v2\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\EpargneAccount;
/**
 * UpdateAccountAction updates an existing savings account.
 */
class UpdateAccountAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Account not found: $id");
        }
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
            return $model;
        }
        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to update the account for unknown reasons.');
        }
        return $model;
    }
}


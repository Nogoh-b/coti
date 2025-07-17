<?php

namespace app\modules\v2\modules\epargne\controllers\actions\products;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v2\base\BaseAction;
/**
 * UpdateProductAction updates an existing product record.
 */
class UpdateProductAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['idproduct_market' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Product not found: $id");
        }

        // Get body params or form-data POST
        $params = Yii::$app->getRequest()->getBodyParams();
        if (empty($params)) {
            $params = Yii::$app->getRequest()->post();
        }
        return $params;
        // Load both named and unnamed payloads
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
            throw new ServerErrorHttpException('Failed to update the product for unknown reasons.');
        }

        return $model;
    }
}


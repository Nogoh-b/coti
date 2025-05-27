<?php

namespace app\modules\v1\modules\epargne\controllers\actions\products;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v1\base\BaseAction;

class DisableProductAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['idproduct_market' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Product not found: $id");
        }
        $model->status = 0;
        if ($model->save(false, ['status'])) {
            // Return the updated model
            return $model;
        }
        throw new ServerErrorHttpException('Failed to disable the product for unknown reasons.');
    }
}


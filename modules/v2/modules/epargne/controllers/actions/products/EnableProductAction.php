<?php

namespace app\modules\v1\modules\epargne\controllers\actions\products;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v1\base\BaseAction;
/**
 * EnableProductAction reactivates a previously disabled product.
 */
class EnableProductAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['idproduct_market' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Product not found: $id");
        }
        $model->status = 1;
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to enable the product for unknown reasons.');
    }
}


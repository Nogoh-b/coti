<?php

namespace app\modules\v1\modules\epargne\controllers\actions\products;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v1\base\BaseAction;

/**
 * ViewProductAction returns details of a single product.
 */
class ViewProductAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['idproduct_market' => $id, 'status' => 1]);
        if (!$model) {
            throw new NotFoundHttpException("Product not found: $id");
        }
        return $model;
    }
}


<?php

namespace app\modules\v1\modules\epargne\controllers\actions\products;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v1\base\BaseAction;
/**
 * CreateProductAction handles the creation of a new product.
 */
class CreateProductAction extends BaseAction
{
    public function run()
    {
        $model = new $this->modelClass();
        $params = Yii::$app->getRequest()->getBodyParams();
        $model->load($params, '');

        if ($model->save()) {
            Yii::$app->getResponse()->setStatusCode(201);
            return $model;
        }

        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to create the product for unknown reasons.');
        }

        return $model;
    }
}


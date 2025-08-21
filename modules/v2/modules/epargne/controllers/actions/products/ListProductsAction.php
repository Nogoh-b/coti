<?php

namespace app\modules\v2\modules\epargne\controllers\actions\products;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v2\base\BaseAction;

/**
 * ListProductsAction lists active financial products.
 */
class ListProductsAction extends BaseAction
{
    public function run()
    {
        // Build query for active products
        $query = $this->modelClass::find()
            ->where(['status' => 1]);

        // Use BaseAction to prepare data provider
        return $this->prepareDataProvider($query);
    }
}


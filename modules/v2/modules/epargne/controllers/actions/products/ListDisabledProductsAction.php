<?php

namespace app\modules\v2\modules\epargne\controllers\actions\products;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v2\base\BaseAction;
/**
 * ListDisabledProductsAction lists products marked as inactive.
 */
class ListDisabledProductsAction extends BaseAction
{
    public function run()
    {
        $query = $this->modelClass::find()
            ->where(['status' => 0]);

        return $this->prepareDataProvider($query);
    }
}

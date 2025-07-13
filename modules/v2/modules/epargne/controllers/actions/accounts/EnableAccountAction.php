<?php

namespace app\modules\v2\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\EpargneAccount;
/**
 * EnableAccountAction reactivates an inactive account.
 */
class EnableAccountAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Account not found: $id");
        }
        $model->status = 1;
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to enable the account for unknown reasons.');
    }
}


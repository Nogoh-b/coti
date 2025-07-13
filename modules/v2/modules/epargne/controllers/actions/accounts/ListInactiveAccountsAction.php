<?php

namespace app\modules\v1\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;
/**
 * ListInactiveAccountsAction lists accounts marked as inactive.
 */
class ListInactiveAccountsAction extends BaseAction
{
    public function run()
    {
        $query = $this->modelClass::find()
            ->where(['status' => 0]);
        return $this->prepareDataProvider($query);
    }
}


<?php

namespace app\modules\v1\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;

/**
 * ListAccountsAction lists active savings accounts.
 */
class ListAccountsAction extends BaseAction
{
    public function run()
    {
        $query = $this->modelClass::find()
            ->where(['status' => 1]);
        return $this->PrepareDataProvider($query);
    }
}


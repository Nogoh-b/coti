<?php

namespace app\modules\v1\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;
/**
 * ActivityAction returns transaction history of an account.
 */
class GetCodeCash extends BaseAction
{
    public function run($number_saving_account)
    {
        return CodeCash::getCodeCash();
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Account not found: $id");
        }
        $query = $model->getTransactions(); // assumes relation defined
        return $this->prepareDataProvider($query);
    }

    
}


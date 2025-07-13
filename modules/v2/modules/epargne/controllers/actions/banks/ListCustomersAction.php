<?php

namespace app\modules\v1\modules\epargne\controllers\actions\banks;

use Yii;
use yii\rest\Action;
use yii\web\ServerErrorHttpException;

/**
 * ListCustomersAction lists all customers linked to a given bank system.
 */
class ListCustomersAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $bank = $this->modelClass::findOne(['idbank_system' => $id]);
        if (!$bank) {
            throw new NotFoundHttpException("Bank not found: $id");
        }
        $query = $bank->getPersonnes();
        try {
            return $this->prepareDataProvider($query);
        } catch (InvalidConfigException $e) {
            return $query->all();
        }
    }
}
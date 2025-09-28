<?php

namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\rest\Action;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\CoreApiHelper;
/**
 * ListCustomersAction lists all customers linked to a given bank system.
 */
class ListCustomersAction extends \app\modules\v2\base\BaseAction
{
    use CoreApiHelper; 
    public function run($id)
    {
        $params = Yii::$app->request->getQueryParams();
        $response = $this->callCore('GET', 'customer/v2', [], $params);
        return $response;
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
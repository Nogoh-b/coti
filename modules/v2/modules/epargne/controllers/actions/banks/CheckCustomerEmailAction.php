<?php
namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\rest\Action;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\CoreApiHelper;

class CheckCustomerEmailAction extends Action
{
    use CoreApiHelper;
    public function run($id)
    {
        $params = Yii::$app->request->getQueryParams();
        $response = $this->callCore('GET', 'customer/kyc/checkEmail', [], $params);
        return $response;
    }
}

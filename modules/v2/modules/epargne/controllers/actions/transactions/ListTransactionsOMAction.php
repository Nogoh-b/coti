<?php
namespace app\modules\v2\modules\epargne\controllers\actions\transactions;
use app\modules\v2\base\CoreApiHelper;
use yii\rest\Action;
use Yii;

class ListTransactionsOMAction extends Action
{
    use CoreApiHelper;

    public function run($id = null)
    {
        $params = Yii::$app->request->getQueryParams();
        return  $this->callCore('GET', 'transaction-saving-account/om', [], $params);
    }
}

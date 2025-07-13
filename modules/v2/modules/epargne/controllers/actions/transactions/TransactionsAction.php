<?php
namespace app\modules\v2\modules\epargne\controllers\actions\transactions;
use app\modules\v2\base\CoreApiHelper;
use yii\rest\Action;
use Yii;

class TransactionsAction extends Action
{
    use CoreApiHelper;
    /**
     * TODO: implémenter la logique de AccountTransactionsAction
     * Vous pouvez récupérer $this->modelClass ou injecter vos modèles custom.
     */
    public function run($id = null)
    {
        $params = Yii::$app->request->getQueryParams();
        return  $this->callCore('GET', 'transaction-saving-account', [], $params);
    }
}

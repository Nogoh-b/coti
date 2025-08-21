<?php
namespace app\modules\v2\modules\epargne\controllers\actions\transactions;
use app\modules\v2\base\CoreApiHelper;
use yii\rest\Action;
use Yii;
class AccountTransactionsAction extends Action
{
    use CoreApiHelper;
    /**
     * TODO: implémenter la logique de AccountTransactionsAction
     * Vous pouvez récupérer $this->modelClass ou injecter vos modèles custom.
     */
    public function run($id = null)
    {
        $params = Yii::$app->request->getQueryParams();
        $response = $this->callCore('GET', 'savings-accounts/'. $id .'/transactions', [], $params);
        return $response;
    }
}

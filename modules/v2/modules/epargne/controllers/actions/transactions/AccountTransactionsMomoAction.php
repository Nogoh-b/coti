<?php
namespace app\modules\v2\modules\epargne\controllers\actions\transactions;
use app\modules\v2\base\CoreApiHelper;
use yii\rest\Action;
use Yii;
class AccountTransactionsMomoAction extends Action
{
    use CoreApiHelper;
    /**
     * TODO: implémenter la logique de AccountTransactionsAction
     * Vous pouvez récupérer $this->modelClass ou injecter vos modèles custom.
     */
    public function run($code_customer = null)
    {
        $params = Yii::$app->request->getQueryParams();
        $response = $this->callCore('GET', 'savings-accounts/'. $code_customer .'/transactions/momo', [], $params);
    }
}

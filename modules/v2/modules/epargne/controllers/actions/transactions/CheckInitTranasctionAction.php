<?php
namespace app\modules\v2\modules\epargne\controllers\actions\transactions;
use app\modules\v2\base\CoreApiHelper;
use yii\rest\Action;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;

class CheckInitTranasctionAction extends Action
{
    use CoreApiHelper;
    /**
     * TODO: implémenter la logique de TransferAction
     * Vous pouvez récupérer $this->modelClass ou injecter vos modèles custom.
     */
    public function run($code = null)
    {
        $txService = new EpargneTransactionService();
        $tx = $txService->checkInitTransaction($code,null);
        if($tx['data'])
            return $tx['data'];
        return ['success' => false, 'message' => 'Transaction non trouvée'];
    }
}

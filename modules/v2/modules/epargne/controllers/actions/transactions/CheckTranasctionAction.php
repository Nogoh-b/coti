<?php
namespace app\modules\v2\modules\epargne\controllers\actions\transactions;
use app\modules\v2\base\CoreApiHelper;
use yii\rest\Action;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;

class CheckTranasctionAction extends Action
{
    use CoreApiHelper;
    /**
     * TODO: implémenter la logique de TransferAction
     * Vous pouvez récupérer $this->modelClass ou injecter vos modèles custom.
     */
    public function run($reference = null)
    {
        $txService = new EpargneTransactionService();
        $tx = $txService->checkTransaction($reference);
        if($tx['data'])
            return $tx['data'];
        return ['success' => false, 'message' => 'Transaction non trouvée'];
    }
}

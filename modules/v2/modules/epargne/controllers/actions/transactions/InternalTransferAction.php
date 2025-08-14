<?php
namespace app\modules\v2\modules\epargne\controllers\actions\transactions;

use Yii;
use app\modules\v2\components\Payment;
use app\modules\v2\base\BaseAction;
use yii\web\BadRequestHttpException;
use app\modules\v2\modules\epargne\models\DataBankOperator;
use app\modules\v2\modules\epargne\models\BankOperator;
use app\modules\v2\modules\epargne\models\TransactionEpargneAccount;
use app\modules\v2\base\CoreApiHelper;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;

// 1. Dépôt en espèces
class InternalTransferAction extends BaseAction
{
    use CoreApiHelper;
    protected function run()
    {

        // Payment::buy(data)
       $json = Yii::$app->request->getRawBody();
        $params = json_decode($json, true); // Convert JSON to array
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\BadRequestHttpException('Invalid JSON data');
        }

        // Pass the decoded array instead of raw JSON string
        $response = $this->callCore('POST', 'transaction-saving-account/internal_transfer', $params, []);
        
        return $response;

        

    }
}

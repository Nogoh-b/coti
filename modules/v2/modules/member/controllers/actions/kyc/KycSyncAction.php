<?php

namespace app\modules\v2\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\base\CoreApiHelper;
class KycSyncAction extends BaseAction
{
    use CoreApiHelper;
    public function run()
    {
        // 1️⃣ Récupérer les codes clients à synchroniser
        $codes = PersonneInBankSystem::findCodesWithIncompleteValidatedKyc(
            ['front_cni', 'back_cni', 'selfie']
        );

        if (empty($codes)) {
            return ['message' => 'Aucun client à synchroniser.'];
        }

        // 2️⃣ Préparer les paramètres à envoyer au Core API
        $params = [
            'items' => $codes
        ];
        // return $codes;

        // 3️⃣ Appeler le Core API
        $response = $this->callCore(
            'POST',
            'customer/sync-kyc', // endpoint côté Core
            $params
        );
        try {
        } catch (\Throwable $e) {
            throw new ServerErrorHttpException(
                'Erreur lors de la synchronisation KYC : ' . $e->getMessage()
            );
        }

        // 4️⃣ Retourner la réponse du Core API
        return [
            'synced_count' => count($codes),
            'response'     => $response
        ];
    }
}

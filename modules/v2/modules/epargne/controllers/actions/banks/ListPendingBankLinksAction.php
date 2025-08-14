<?php

namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\modules\member\models\DocumentKyc;
use app\modules\v2\base\CoreApiHelper;
use app\modules\v2\modules\epargne\services\CompteEpargneService;

class ListPendingBankLinksAction extends BaseAction
{
    use CoreApiHelper;

    public function run()
    {
        $pendingLinks = PersonneInBankSystem::find()
            ->where(['status' => 2])
            ->with('personne')
            ->all();

        $results = []; // ✅ Initialisation ici

        foreach ($pendingLinks as $link) {
            $cEservice = new CompteEpargneService();

            $coreData = $cEservice->getAccount($link->number_saving_account ?? null);

            $coreDocs = $this->callCore('GET', 'customer/'. $link->code_customer.'/documents', []);

            $kycDocs = DocumentKyc::find()
                ->where(['personneId' => $link->personne_id])
                ->asArray()
                ->all();

            $results[] = [
                'personne' => $link->personne,
                'code_customer' => $link->code_customer,
                'number_saving_account' => $link->number_saving_account,
                'core_account' => $coreData ?? null,
                'documents_kyc' => $kycDocs,
                'coreDocs' => $coreDocs['data'] ?? null
            ];
        }

        return $results;
    }
}

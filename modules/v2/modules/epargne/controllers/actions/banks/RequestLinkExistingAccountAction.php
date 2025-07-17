<?php
namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\web\BadRequestHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\components\CoreApiHelper;
use app\modules\v2\modules\epargne\services\CompteEpargneService;

class RequestLinkExistingAccountAction extends BaseAction
{
    public function run()
    {
        $request = Yii::$app->request->post();
        $personneId = $request['personne_id'] ?? null;
        $bankSystemId = $request['bank_system_id'] ?? null;
        $numberSavingAccount = $request['number_saving_account'] ?? null;

        if (!$personneId || !$bankSystemId || !$numberSavingAccount) {
            throw new BadRequestHttpException("personne_id, bank_system_id et number_saving_account sont requis.");
        }
        $cEservice = new CompteEpargneService();
        return $cEservice->getAccount($numberSavingAccount);

        if (!$coreResponse || empty($coreResponse['success']) || empty($coreResponse['data'])) {
            throw new BadRequestHttpException("Ce compte n'existe pas dans le core.");
        }

        $coreData = $coreResponse['data'];
        $codeCustomer = $coreData['code_customer'] ?? null;

        if (!$codeCustomer) {
            throw new BadRequestHttpException("Impossible de récupérer le code client du compte.");
        }

        $relation = PersonneInBankSystem::findOne([
            'personne_id' => $personneId,
            'bank_system_idbank_system' => $bankSystemId
        ]);

        if (!$relation) {
            // Étape 0 : créer la liaison complète
            $relation = new PersonneInBankSystem();
            $relation->personne_id = $personneId;
            $relation->bank_system_idbank_system = $bankSystemId;
            $relation->code_customer = $codeCustomer;
            $relation->number_saving_account = $numberSavingAccount;
            $relation->status = 0; // En attente de validation
            $relation->date = date('Y-m-d H:i:s');

            if (!$relation->save()) {
                return ['success' => false, 'errors' => $relation->errors];
            }

            return ['success' => true, 'message' => 'Liaison soumise pour validation.'];
        }

        // Étape 1 : la relation existe déjà sans numéro de compte
        if ($relation->number_saving_account) {
            throw new BadRequestHttpException("Cette personne est déjà liée à un compte.");
        }

        // Vérifier correspondance des codes clients
        if ($relation->code_customer !== $codeCustomer) {
            throw new BadRequestHttpException("Ce compte n'appartient pas au client enregistré.");
        }

        $relation->number_saving_account = $numberSavingAccount;
        $relation->status = 0;
        $relation->date = date('Y-m-d H:i:s');

        if (!$relation->save()) {
            return ['success' => false, 'errors' => $relation->errors];
        }

        return ['success' => true, 'message' => 'Compte soumis pour validation.'];
    }
}

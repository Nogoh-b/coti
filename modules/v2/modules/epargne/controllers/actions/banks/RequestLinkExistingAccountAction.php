<?php
namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\web\BadRequestHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\base\CoreApiHelper;
use app\modules\v2\modules\epargne\services\CompteEpargneService;
class RequestLinkExistingAccountAction extends BaseAction
{
    use CoreApiHelper;

    public function run()
    {
        $request = Yii::$app->request->post();
        $personneId = $request['personne_id'] ?? null;
        $bankSystemId = $request['bank_system_id'] ?? null;
        $numberSavingAccount = $request['number_saving_account'] ?? null;
        $relation = PersonneInBankSystem::findOne([
            'personne_id' => $personneId,
            'bank_system_idbank_system' => $bankSystemId
        ]);
        if ($relation) {
            return ['success' => true, 'message' => 'Votre compte coti est eja lié à un compte epargne'];
        }

        $cEservice = new CompteEpargneService();
        $resp =  $cEservice->getAccount($numberSavingAccount);
        // return $resp['type_savings_account']['canCreateOnline'];
        if($resp['type_savings_account']['canCreateOnline'] != 1 && !isset($request['actor'])){
            throw new BadRequestHttpException("Ce compte n'est pas éligible à la création en ligne.");
        }
        if($resp['type_savings_account']['canCreateOnline'] == 1 && isset($request['actor'])){
            throw new BadRequestHttpException("Ce compte n'est pas éligible à la jointure structure.");
        }
        $sa = $this->callCore('GET', 'savings-accounts/'.$numberSavingAccount.'/request-link');
        return $sa;

        if (!$personneId || !$bankSystemId || !$numberSavingAccount) {
            throw new BadRequestHttpException("personne_id, bank_system_id et number_saving_account sont requis.");
        }
        $cEservice = new CompteEpargneService();
        $coreResponse = $cEservice->getAccount($numberSavingAccount);
        if (!$coreResponse) {
            throw new BadRequestHttpException("Ce compte n'existe pas dans le core.");
        }

        $coreData = $coreResponse;//['data'];
        $codeCustomer = $coreData['customer']['customer_code'] ?? null;
        $emailCustomer = $coreData['customer']['email'] ?? null;


        if (!$emailCustomer) {
            throw new BadRequestHttpException("Impossible de faire la liaison ; vous devez avoir une adresse mail dans le Bank System.");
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
            $relation->status = 2; // En attente de validation
            $relation->date = date('Y-m-d H:i:s');

            if (!$relation->save()) {
                return ['success' => false, 'errors' => $relation->errors];
            }

            return ['success' => true, 'message' => 'Liaison soumise pour validation.'];
        }

        // Étape 1 : la relation existe déjà sans numéro de compte
        if ($relation->number_saving_account && $relation->status != 2) {
            throw new BadRequestHttpException("Cette personne est déjà liée à un compte.");
        }

        // Vérifier correspondance des codes clients
        if ($relation->code_customer !== $codeCustomer) {
            throw new BadRequestHttpException("Ce compte n'appartient pas au client enregistré.");
        }

        $relation->number_saving_account = $numberSavingAccount;
        $relation->status = 2;
        $relation->date = date('Y-m-d H:i:s');

        if (!$relation->save()) {
            return ['success' => false, 'errors' => $relation->errors];
        }

        return ['success' => true, 'message' => 'Compte soumis pour validation.'];
    }
}

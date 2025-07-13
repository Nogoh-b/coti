<?php

namespace app\modules\v1\modules\member\controllers\actions\epargne;

use Yii;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\PersonneInBankSystem;
use app\modules\v1\modules\member\models\Personne;

/**
 * ValidateAccountAction creates the link between a person and a bank system
 * once their KYC documents are all validated.
 */
class ValidateAccountAction extends BaseAction
{
    /**
     * Runs the validation of the account for the given person and bank system.
     * @param int $personneId the ID of the person
     * @param int $bankSystemId the ID of the bank system
     * @param string $codeCustomer the customer code to assign
     * @param string|null $date (optional) the date of linkage; defaults to now
     * @return PersonneInBankSystem the new pivot record
     * @throws ServerErrorHttpException on failure or if relation already exists
     */
    public function run($id, $bankSystemId, $codeCustomer, $date = null)
    {
        // Check if relation already exists
        $existing = PersonneInBankSystem::findOne([
            'personne_id'               => $id,
            'bank_system_idbank_system' => $bankSystemId,
        ]);
        if ($existing) {
            throw new ServerErrorHttpException('Account already validated for this bank system.');
        }


        // Create the pivot record
        $link = new PersonneInBankSystem();
        $link->personne_id               = $id;
        $link->bank_system_idbank_system = $bankSystemId;
        $link->code_customer             = $codeCustomer;
        $link->date                      = $date ?: date('Y-m-d H:i:s');

        if ($link->save(false)) {
            Yii::$app->getResponse()->setStatusCode(201);
            return $link;
        }

        throw new ServerErrorHttpException('Failed to validate account relation.');
    }
}

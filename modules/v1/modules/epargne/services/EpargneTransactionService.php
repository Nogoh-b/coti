<?php
namespace app\modules\v1\modules\epargne\services;

use Yii;
use app\modules\v1\components\Payment;
use app\modules\v1\base\BaseAction;
use yii\web\BadRequestHttpException;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\epargne\models\BankOperator;
use app\modules\v1\modules\epargne\models\TransactionEpargneAccount;
use app\modules\v1\base\CoreApiHelper;

class EpargneTransactionService
{
    use CoreApiHelper;

    public function processDepositCash(array $data , $provider)
    {

        // return Payment::sendEmail('ookok');
        // Payment::buy(data)
        $dto = Yii::$app->request->getBodyParams();
        $json = Yii::$app->request->getRawBody();
        $dto = json_decode($json,true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\BadRequestHttpException('Invalid JSON data');
        }
        $sA = Yii::$app->runAction(
            'v1/epargne/epargne-account/view-account',
            [
                'number_saving_account' => $dto['target_savings_account_code'],
            ]
        );

        // Recherche du compte opérateur
        $dataBank = $this->findBankOperator($sA['data']['personne_id'], $provider);
        
        if (!$dataBank) {
            throw new \yii\web\NotFoundHttpException('Aucun Compte '. $provider.' associé à ce compte');
        }

       $paymentData = $provider != Payment::PROVIDER_MOMO ? (object)[
            'provider' => $provider,  // ou Payment::PROVIDER_MOMO
            'type' => 234,        // type de transaction pour calcul commission
            'amount' => $dto['amount'],                  // montant de la transaction
            'number' => $dataBank->bankNumber,            // numéro de l'abonné (OM ou MOMO)
            'linkCodeCash' => '106b5d5c-a903-4ddc-bca4-773d86358203'          // code de lien de paiement
        ]
        : (object)[
            'provider' => $provider,  // ou Payment::PROVIDER_MOMO
            'nameReceive' => $dataBank->nameReceive,        // type de transaction pour calcul commission
            'amount' => $dto['amount'],                  // montant de la transaction
            'bankNumber' => $dataBank->bankNumber,            // numéro de l'abonné (OM ou MOMO)
        ];

        $result = $provider == Payment::PROVIDER_MOMO ? Payment::withdrawal($paymentData) : Payment::buy($paymentData);
        return $result;
        $dto['token'] = $result['request_payload']['externalId'];
        $response = $this->callCore('POST', 'transaction-saving-account/om_deposit', $dto);
        $txModel = new TransactionEpargneAccount();
    
        if(isset($response)){
            $tx = $response['data'];
            $amount = $tx['amount'];
            $txModel->amount = $amount;
            $txModel->target_credit_debit_id = intval($dto['target_savings_account_code']);
            $txModel->type = 'credit';
            $txModel->etat = (String) $tx['status'];
            $txModel->payTokenProvider = $tx['payment_token_provider'];
            $txModel->provider = $provider;
            $txModel->paymentCode = $tx['payment_code'];
            $txModel->number = $dataBank->bankNumber;
            $txModel->personne_id = $sA['data']['personne_id'];
            $txModel->save(false);
        }
        // return [11, $txModel];
        return $txModel;
    }

    protected function findBankOperator(int $personneId, string $providerCode): ?DataBankOperator
    {
        $dataBanks = DataBankOperator::find()
            ->where(['memberId' => $personneId])
            ->all();

        foreach ($dataBanks as $dbo) {
            if (isset($dbo->bankOperator) && $dbo->bankOperator->code == $providerCode) {
                return $dbo;
            }
        }

        return null;
    }
}
<?php
namespace app\modules\v2\modules\epargne\services;

use Yii;
use app\modules\v2\components\Payment;
use app\modules\v2\base\BaseAction;
use yii\web\BadRequestHttpException;
use app\modules\v2\modules\epargne\models\DataBankOperator;
use app\modules\v2\modules\epargne\models\BankOperator;
use app\modules\v2\modules\epargne\models\TransactionEpargneAccount;
use app\modules\v2\base\CoreApiHelper;
use app\components\StringManager;

class EpargneTransactionService
{
    use CoreApiHelper;

    public function processDepositCash(array $data , $provider, $isCredit = true)
    {

        // Payment::buy(data)
        $dto = Yii::$app->request->getBodyParams();
        $json = Yii::$app->request->getRawBody();
        $dto = json_decode($json,true);
        $dto['token'] = (string)StringManager::setToken()  ;
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\BadRequestHttpException('Invalid JSON data');
        }

        $sA = Yii::$app->runAction(
            'v2/epargne/epargne-account/view-account',
            [
                'number_saving_account' => $dto['target_savings_account_code'],
            ]
        );

        // Recherche du compte opérateur
        /*$dataBank = $this->findBankOperator($sA['personne_id'], $provider);
        
        if (!$dataBank) {
            throw new \yii\web\NotFoundHttpException('Aucun Compte '. $provider.' associé à ce compte');
        }*/
        

       $paymentData = true ? (object)[
    //    $paymentData = $provider != Payment::PROVIDER_MOMO ? (object)[
            'provider' => $provider,  // ou Payment::PROVIDER_MOMO
            'type' => 234,        // type de transaction pour calcul commission
            'amount' => $dto['amount'],                  // montant de la transaction
            'number' => $dto['phoneNumber'],            // numéro de l'abonné (OM ou MOMO)
            'linkCodeCash' => $sA['code_cash'],          // code de lien de paiement
            'token' => $dto['token']       
            
        ]
        : (object)[
            'provider' => $provider,  // ou Payment::PROVIDER_MOMO
            'nameReceive' => $dataBank->nameReceive,        // type de transaction pour calcul commission
            'amount' => $dto['amount'],                  // montant de la transaction
            'number' => $dto['phoneNumber'],            // numéro de l'abonné (OM ou MOMO)
        ];
        $dto['commission'] = Payment::calculCommission($paymentData->type,  $paymentData->amount, $paymentData->provider) ?? 0;

        $endpoint = $provider == Payment::PROVIDER_MOMO ? 'transaction-saving-account/momo_deposit' : 'transaction-saving-account/om_deposit';
        $responseCore = $this->callCore('POST', $endpoint, $dto);

        $result =  Payment::buy($paymentData);
        if (is_string($result)) {
            $result = json_decode($result); // maintenant $result est un objet
        }
        $dto['payment_code'] = $result->data->payToken ?? null;
        $dto['payment_token_provider'] = $result->data->id ?? null;
        $tx = $this->callCore('PATCH', 'transaction-saving-account/'.$responseCore['data']['id'].'/update-provider-info', $dto);

        return $tx;
        /*if (isset($result->data->payToken) && isset($responseCore['data'])) {
            $model = [
                'payment_token_provider' => $result->data['payToken'],
                'status_provider' => $result->data['paymentStatus'],
                'payment_code' => $result->data['id'],
                'commission' => Payment::calculCommission($paymentData->type,  $paymentData->amount, $paymentData->provider),
            ];   
            $responseCore = $this->callCore('PATCH', 'transaction-saving-account/'.$responseCore['data']['id'].'/update-provider-info', $dto);

        }*/
        // return $result;
        // $result = $provider == Payment::PROVIDER_MOMO ? Payment::withdrawal($paymentData) : Payment::buy($paymentData);
        return $responseCore;
        $txModel = new TransactionEpargneAccount();
    
        if(isset($responseCore)){
            $tx = $responseCore['data'];
            $amount = $tx['amount'];
            $txModel->amount = $amount;
            $txModel->target_credit_debit_id = intval($dto['target_savings_account_code']);
            $txModel->type = 'credit';
            $txModel->etat = (String) $tx['status'];
            $txModel->payTokenProvider = $tx['payment_token_provider'];
            $txModel->provider = $provider;
            $txModel->paymentCode = $tx['payment_code'];
            $txModel->number = $dataBank->bankNumber;
            $txModel->personne_id = $sA['personne_id'];
            $txModel->save(false);
        }
        // return [11, $txModel];
        return $txModel;
    }


    public function processWithdrawalCash(array $data , $provider, $isCredit = true)
    {

        // return Payment::sendEmail('ookok');
        // Payment::buy(data)
        if(!isset($data)){
            $dto = Yii::$app->request->getBodyParams();
            $json = Yii::$app->request->getRawBody();
            $dto = json_decode($json,true);
        }
        else{

          $dto = $data;  
        }
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\BadRequestHttpException('Invalid JSON data');
        }

        $sA = Yii::$app->runAction(
            'v2/epargne/epargne-account/view-account',
            [
                'number_saving_account' => $dto['origin_savings_account_code'],
            ]
        );
  

        // Recherche du compte opérateur
        $dataBank = $this->findBankOperator($sA['personne_id'], $provider);
        
        if (!$dataBank) {
            throw new \yii\web\NotFoundHttpException('Aucun Compte '. $provider.' associé à ce compte');
        }
        $dto['token'] = (string)StringManager::setToken()  ;


        $dto['token'] = (string)StringManager::setToken();
        $dto['phoneNumber'] = $dataBank->bankNumber;
        
        $paymentData = (object)[
                'provider' => $provider,  // ou Payment::PROVIDER_MOMO
                'nameReceive' => $dataBank->nameReceive,        // type de transaction pour calcul commission
                'amount' => intval($dto['amount']),                  // montant de la transaction
                'bankNumber' => $dataBank->bankNumber,            // numéro de l'abonné (OM ou MOMO)
                'token' => $dto['token']            // numéro de l'abonné (OM ou MOMO)
            ];
        
        $endpoint = $provider == Payment::PROVIDER_MOMO ? 'transaction-saving-account/momo_withdrawal' : 'transaction-saving-account/om_withdrawal';
        $response = $this->callCore('POST', $endpoint, $dto);
        $result = Payment::withdrawal($paymentData);
        BankOperator::updateSoldeDataBankOperators( $provider , BankOperator::DEBIT_OPERATION , intval($dto['amount']));
        $dto['payment_code'] = $result['data']['payToken'] ?? null;
        $dto['payment_token_provider'] = $result['data']['id'] ?? null;
        $tx = $this->callCore('PATCH', 'transaction-saving-account/'.$response['data']['id'].'/update-provider-info', $dto); 

        $txModel = new TransactionEpargneAccount();
    
        if(isset($response)){
            $tx = $response['data'];
            $amount = $tx['amount'];
            $txModel->amount = $amount;
            $txModel->target_credit_debit_id = intval($dto['origin_savings_account_code']);
            $txModel->type = 'credit';
            // $txModel->token = $dto['token'];
            $txModel->etat = (String) $tx['status'];
            $txModel->payTokenProvider = $tx['payment_token_provider'];
            $txModel->provider = $provider;
            $txModel->paymentCode = $tx['payment_code'];
            $txModel->number = $dataBank->bankNumber;
            $txModel->personne_id = $sA['personne_id'];
            $txModel->save(false);
        }
        // return [11, $txModel];
        return $tx;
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
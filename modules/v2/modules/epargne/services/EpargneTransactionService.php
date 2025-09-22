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
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use yii\web\ServerErrorHttpException;

class EpargneTransactionService
{
    const DEPOSIT_LOANS = "DEPOSIT_LOANS";
    const LOANS_REPAYMENT = "LOANS_REPAYMENT";
    const BUY_SALARY = "BUY_SALARY";

    //tx_Type
    const BUY_SAVING_PROJECT = "BUY_SAVING_PROJECT";
    const BUY_PENALITY_SAVING_PROJECT = "BUY_PENALITY_SAVING_PROJECT";
    const MOMO_DEPOSIT = "MOMO_DEPOSIT";
    const OM_DEPOSIT = "OM_DEPOSIT";
    
    use CoreApiHelper;

    public function processDepositCash(array $data , $provider, $txType)
    {

        // Payment::buy(data)
        $dto = Yii::$app->request->getBodyParams();
        $json = Yii::$app->request->getRawBody();
        $dto = json_decode($json,true);
        $dto['token'] = (string)StringManager::setToken()  ;
        $dto['is_locked'] = $data['is_locked'] ?? null  ;
        $dto['target_savings_account_code'] = $dto['target_savings_account_code'] ?? $data['target_savings_account_code'] ?? null  ;
        // $provider = $is_locked  ;
        $dto['tx_project_id'] = Yii::$app->request->getQueryParams()['id'] ?? null  ;
        $dto['step_saving_projet'] = $data['step_saving_project'] ?? null  ;
        $dto['tx_type'] = $txType ?? null  ;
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
        $dto['payment_code'] = $result->data->id ?? null;
        $dto['payment_token_provider'] = $result->data->payToken ?? null;
        $tx = $this->callCore('PATCH', 'transaction-saving-account/'.$responseCore['data']['id'].'/update-provider-info', $dto);

        return $tx;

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
                'nameReceive' => $dataBank->nameReceive,        
                'amount' => intval($dto['amount']),                  // montant de la transaction
                'bankNumber' => $dataBank->bankNumber,            // numéro de l'abonné (OM ou MOMO)
                'token' => $dto['token']            
            ];
        
        $endpoint = $provider == Payment::PROVIDER_MOMO ? 'transaction-saving-account/momo_withdrawal' : 'transaction-saving-account/om_withdrawal';
        $response = $this->callCore('POST', $endpoint, $dto);
        $result = Payment::withdrawal($paymentData);
        /*try {
            $result = Payment::withdrawal($paymentData);
        } catch (\Throwable $th) {
            return 'FAILED';

            $dto['status_provider'] = 'FAILED';
            $tx = $this->callCore('PATCH', 'transaction-saving-account/'.$response['data']['id'].'/update-provider-info', $dto); 
            throw new ServerErrorHttpException(
                $th->getMessage() ?? 'Une erreur est survenue',
                $th->getCode()
            );
        }*/
        if (isset($result['statusCode']) && $result['statusCode'] >= 400) {
            $dto['status_provider'] = 'FAILED';
            $tx = $this->callCore('PATCH', 'transaction-saving-account/'.$response['data']['id'].'/update-provider-info', $dto); 
            throw new ServerErrorHttpException(
                $result['message'] ?? 'Une erreur est survenue',
                $result['statusCode']
            );
        }
        BankOperator::updateSoldeDataBankOperators( $provider , BankOperator::DEBIT_OPERATION , intval($dto['amount']));
        /*if (is_string($result)) {
            $result = json_decode($result); // maintenant $result est un objet
        }*/
        $dto['payment_code'] = $result['data']['id'] ?? null;
        $dto['payment_token_provider'] = $result['data']['payToken'] ?? null;
        $tx = $this->callCore('PATCH', 'transaction-saving-account/'.$response['data']['id'].'/update-provider-info', $dto); 
        return $tx;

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


    public function performInternalTransferForTontine(array $dto){

        return $this->callCore('POST', 'transaction-saving-account/buy_tontine', $dto, []);
    }

    public function performTransactionProject(array $dto){

        return $this->callCore('POST', 'transaction-saving-account/transaction_project', $dto, []);
    }

    public function performInternalTransferForReceiveTontine(array $dto){
        return $this->callCore('POST', 'transaction-saving-account/receive_tontine', $dto, []);
    }  

    public function performInternalTransferForReceiveProject(array $dto){
        return $this->callCore('POST', 'transaction-saving-account/receive_tontine', $dto, []);
    }

    public function checkTransaction($reference){
        return $this->callCore('GET', 'transaction-saving-account/check-payment/'. $reference, [], []);
    }  

    public function checkInitTransaction($code , $dto){
        return $this->callCore('GET', 'savings-accounts/'. $code .'/check-init-transaction', $dto, []);
    }

    public function checkInitTransactionProjectEpargne($code , $dto){
        return $this->callCore('GET', 'savings-accounts/'. $code .'/check-init-transaction-projet-epargne' , $dto, []);
    }

    public function buyProjectEpargne(array $dto){

        $result = $this->processDepositCash($dto, $dto['provider'], EpargneTransactionService::BUY_SAVING_PROJECT);
        return $result;
    }

    /**
    * ProjectTransactionsAction lists transactions of a project.
    *
    * @param int    $id                ID du projet épargne
    * @param array  $params            Paramètres supplémentaires envoyés dans le body JSON:
    *                                  - 'step_saving_project' => int, identifiant de l'étape 
    *                                  - 'tx_project_id'       => int, identifiant de la transaction 
    *                                  - 'tx_type'       => string, type de la transaction 
    *
    * @return mixed                   Résultat du service transactionsSavingAccount
    * @throws NotFoundHttpException   Si le projet ou le compte épargne n'existe pas
    */

    public function transactionsSavingAccount($code, array $params){

        $response = $this->callCore('GET', 'savings-accounts/'. $code .'/transactions-v2', [], $params);
        return $response;
    }    

    /**
    * ProjectTransactionsAction lists transactions of a project.
    *
    * @param int    $id                ID du projet épargne
    * @param array  $params            Paramètres supplémentaires envoyés dans le body JSON:
    *                                  - 'step_saving_project' => int, identifiant de l'étape 
    *                                  - 'tx_project_id'       => int, identifiant de la transaction 
    *                                  - 'tx_type'       => string, type de la transaction 
    *
    * @return mixed                   Résultat du service transactionsSavingAccount stats
    * @throws NotFoundHttpException   Si le projet ou le compte épargne n'existe pas
    */

    public function transactionsSavingAccountStats($code, array $params){

        $response = $this->callCore('GET', 'savings-accounts/'. $code .'/stats-v1', $params, []);
        return $response;
    }

        /**
    * ProjectTransactionsAction lists transactions of a project.
    *
    * @param int    $code                COde du compte épargne
    * @param array  $params            Paramètres supplémentaires envoyés dans le body JSON:
    *                                  - 'step_saving_project' => int, identifiant de l'étape 
    *                                  - 'tx_project_id'       => int, identifiant de la transaction 
    *                                  - 'tx_type'       => string, type de la transaction 
    *
    * @return mixed                   Résultat du service transactionsSavingAccount stats
    * @throws NotFoundHttpException   Si le projet ou le compte épargne n'existe pas
    */
    public function availableBalanceSavingAccount($code, array $params){

        $response = $this->callCore('GET', 'savings-accounts/by-code/'. $code .'/avalaible-balance-v2', $params, []);
        return $response;
        if($response && $response['data'])
            return $response;
        return 0;
    }

        /**
    * ProjectTransactionsAction lists transactions of a project.
    *
    * @param int    $code                ID du projet épargne
    * @param array  $params            Paramètres supplémentaires envoyés dans le body JSON:
    *                                  - 'step_saving_project' => int, identifiant de l'étape 
    *                                  - 'tx_project_id'       => int, identifiant de la transaction 
    *                                  - 'tx_type'       => string, type de la transaction 
    *
    * @return mixed                   Résultat du service transactionsSavingAccount stats
    * @throws NotFoundHttpException   Si le projet ou le compte épargne n'existe pas
    */
    public function unlockTransactions($code, array $params){

        $response = $this->callCore('GET', 'transaction-saving-account/unlock', $params, []);
        if($response && $response['data'])
            return $response;
        return 0;
    }




}
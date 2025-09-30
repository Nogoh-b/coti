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
use app\modules\v2\modules\member\models\Personne;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;

class InitWithDrawalAction extends BaseAction
{
    use CoreApiHelper;
    protected function run()
    {

        // Payment::buy(data)
        $dto = Yii::$app->request->getBodyParams();
        $json = Yii::$app->request->getRawBody();
        $dto = json_decode($json,true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\BadRequestHttpException('Invalid JSON data');
        }
        $person_in_bank =  PersonneInBankSystem::find()
            ->where(['number_saving_account' => $dto['savings_account_code']])
            ->joinWith([
                'personne' => function($query) {
                    $query->select(['id']); // Champs spécifiques
                }
            ])
            ->one();
        if(!isset($person_in_bank))
            throw new \yii\web\BadRequestHttpException('Compte Inexistant');
        
        //payment des frais si le montant en ligne est insufisant
        $saAvalaibleBalanceOnline = $this->callCore('GET', 'savings-accounts/by-code/'.$dto['savings_account_code'].'/avalaible-balance-online', []);
        $commission = 0 ;
        if(!isset($dto['target_saving_account_code'])) 
            $commission = Payment::calculCommission(234, $dto['amount'] - $saAvalaibleBalanceOnline['data'], $dto['type']);
        $dto['amount'] +=  $commission;

        $saAvalaibleBalance = $this->callCore('GET', 'savings-accounts/by-code/'.$dto['savings_account_code'].'/avalaible-balance', []);
        $avalaibleFundBo =BankOperator::hasSufisantFundOnProviderByCode($dto['type'],intval($dto['amount'])) ;


         if(intval($dto['amount']) > Payment::MAX_AMOUNT && !isset($dto['target_saving_account_code']) ){
            if(!isset($dto['day_before_withdraw']))
                throw new \yii\web\BadRequestHttpException('Vous devez renseigner un delais de traitement de 1 jour minimum.');
            if($dto['day_before_withdraw'] < 1){
                if($commission > 0)
                    throw new \yii\web\BadRequestHttpException('Vous ne pouvez pas retirer plus de '.Payment::MAX_AMOUNT.' en ligne. Des frais de '. $commission . ' FCFA seront prélevés sur votre compte. Vous devez choisir un delais de traitement de 1 jour minimum');
                throw new \yii\web\BadRequestHttpException('Vous ne pouvez pas retirer plus de '.Payment::MAX_AMOUNT.' en ligne. Vous devez choisir un delais de traitement de 1 jour minimum');
            }

         }



        if(!$avalaibleFundBo && !isset($dto['target_saving_account_code'])){
            $otherBankOperatorCode = $dto['type'] == 'MOMO' ? 'OM' : 'MOMO';  // Missing semicolon here
            $avalaibleFundBoOther = BankOperator::hasSufisantFundOnProviderByCode($otherBankOperatorCode, intval($dto['amount']));
            if(!$avalaibleFundBoOther) {
                throw new \yii\web\BadRequestHttpException('L\'argent n\'est pas disponible dans les comptes veuillez ressayer plus tard '. $commission);
            }
        }

  
         if(!$avalaibleFundBo && !isset($dto['target_saving_account_code']))
             throw new \yii\web\BadRequestHttpException('L\'argent n\'est pas disponible dans les comptes veuillez ressayer plus tard'. $commission );
            return  $saAvalaibleBalance['data']; 

         if(intval($saAvalaibleBalance['data']) < intval($dto['amount'])  ){
            if($commission > 0)
             throw new \yii\web\BadRequestHttpException('Solde indisponible des frais de '. $commission . ' FCFA seront prélevés sur votre compte');
            throw new \yii\web\BadRequestHttpException('Solde indisponible');
         }

        $person = Personne::findOne($person_in_bank->personne_id);
        $params = [
            "email" => $person->user->email,
            "transactionType" => 0,
            "amount" => $dto['amount'] - $commission,
            "provider" => $dto['type'],
            "savingsAccountCode" => $dto['savings_account_code'],
            
        ];
        if(isset($dto['target_saving_account_code']))
            $params['targetSavingsAccountCode'] = $dto['target_saving_account_code'];

        $resp = $this->callCore('POST', 'otp/send', $params);
        return $resp;
        $service = new EpargneTransactionService();
        $result = $service->processWithdrawalCash($dto, Payment::PROVIDER_MOMO);
        return $result;

        

    }
}

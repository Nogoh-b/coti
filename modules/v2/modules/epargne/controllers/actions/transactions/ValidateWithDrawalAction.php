<?php
namespace app\modules\v2\modules\epargne\controllers\actions\transactions;
use app\modules\v2\base\CoreApiHelper;
use yii\rest\Action;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\modules\member\models\Personne;
use app\modules\v2\components\Payment;

use Yii;

class ValidateWithDrawalAction extends Action
{
   use CoreApiHelper;
    protected function run()
    {
        $dto = Yii::$app->request->getBodyParams();
        $json = Yii::$app->request->getRawBody();
        $dto = json_decode($json,true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\BadRequestHttpException('Invalid JSON data');
        }
        $person_in_bank =  PersonneInBankSystem::find()
            ->where(['number_saving_account' => $dto['origin_savings_account_code']])
            ->joinWith([
                'personne' => function($query) {
                    $query->select(['id']); // Champs spécifiques
                }
            ])
            ->one();
        if(!isset($person_in_bank))
            throw new \yii\web\BadRequestHttpException('Compte Inexistant');
        $person = Personne::findOne($person_in_bank->personne_id);
        $params = [
            "email" => $person->user->email,
            "code" => $dto['code'],
        ];

        $resp = $this->callCore('POST', 'otp/verify', $params);
         if(!isset($resp['data']['amount']))
             throw new \yii\web\BadRequestHttpException($resp['data']['message']);
        $dto = [
            "origin_savings_account_code" => $dto['origin_savings_account_code'],//$person->user->email,
            "amount" => $resp['data']['amount'],
            "day_before_withdraw" => isset($dto['day_before_withdraw']) ?$dto['day_before_withdraw'] : 0,
        ];
        $json = Yii::$app->request->getRawBody();
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\BadRequestHttpException('Invalid JSON data');
        }
        $service = new EpargneTransactionService();
        $result ;

        //payment des frais si le montant en ligne est insufisant
        $saAvalaibleBalanceOnline = $this->callCore('GET', 'savings-accounts/by-code/'.$dto['origin_savings_account_code'].'/avalaible-balance-online', []);
        $commission = 0 ;
        if(!isset($resp['data']['targetSavingsAccountCode'])) 
            $commission = ceil(Payment::calculCommission(234, $dto['amount'] - $saAvalaibleBalanceOnline['data'], $resp['data']['provider']));
        $dto['commission'] = $commission;
        if(intval($dto['amount']) > Payment::MAX_AMOUNT && !isset($resp['data']['targetSavingsAccountCode']) ){
            if(!isset($dto['day_before_withdraw']))
                throw new \yii\web\BadRequestHttpException('Vous devez renseigner un delais de traitement de 1 jour minimum.');
            if($dto['day_before_withdraw'] < 1){
                if($commission > 0)
                    throw new \yii\web\BadRequestHttpException('Vous ne pouvez pas retirer plus de '.Payment::MAX_AMOUNT.' en ligne. Des frais de '. $commission . ' FCFA seront prélevés sur votre compte. Vous devez choisir un delais de traitement de 1 jour minimum');
                throw new \yii\web\BadRequestHttpException('Vous ne pouvez pas retirer plus de '.Payment::MAX_AMOUNT.' en ligne. Vous devez choisir un delais de traitement de 1 jour minimum');
            }
         }
        if(isset($resp['data']['targetSavingsAccountCode']) ){
            $dto['target_savings_account_code'] = $resp['data']['targetSavingsAccountCode'];
            $result = $this->callCore('POST', 'transaction-saving-account/internal_transfer', $dto, []);
        }else{
            $result = $service->processWithdrawalCash($dto, $resp['data']['provider'])  ;
        }
        return $result;

        

    }
}

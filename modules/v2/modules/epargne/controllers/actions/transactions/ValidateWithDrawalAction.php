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
        ];
        $json = Yii::$app->request->getRawBody();
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\BadRequestHttpException('Invalid JSON data');
        }
        $service = new EpargneTransactionService();
        $result ;

        //payment des frais si le montant en ligne est insufisant
        $saAvalaibleBalanceOnline = $this->callCore('GET', 'savings-accounts/by-code/'.$dto['origin_savings_account_code'].'/avalaible-balance-online', []);
        $commission = Payment::calculCommission(234, $dto['amount'] - $saAvalaibleBalanceOnline['data'], $resp['data']['provider']);
        $dto['commission'] = $commission;
        if(isset($resp['data']['targetSavingsAccountCode']) ){
            $dto['target_savings_account_code'] = $resp['data']['targetSavingsAccountCode'];
            $result = $this->callCore('POST', 'transaction-saving-account/internal_transfer', $dto, []);
        }else{
            $result = $service->processWithdrawalCash($dto, $resp['data']['provider'])  ;
        }
        return $result;

        

    }
}

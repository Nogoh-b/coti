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
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\modules\member\models\Personne;
use yii\web\ServerErrorHttpException;
class CompteEpargneService
{
    use CoreApiHelper;

    public function getAccount($number_saving_account)
    {
        if (empty($number_saving_account) || !is_string($number_saving_account)) {
            throw new BadRequestHttpException("Paramètre 'number_saving_account' invalide ou manquant.");
        }

        // Construire l'URL endpoint en utilisant le numéro d'épargne
        $url = 'savings-accounts/by-code/' . urlencode($number_saving_account);
        $response = $this->callCore('GET', $url, [], []);

        // 2) Récupérer le compte retourné
        $account = $response['data'];
        if (!is_array($account)) {
            // Si le format n'est pas un objet JSON
            return $account;
        }

        // 3) Enrichir avec le mapping PersonneInBankSystem basé sur code_customer = number_saving_account
        $mapping = PersonneInBankSystem::find()
            ->where(['number_saving_account' => (string)($number_saving_account)])
            ->one();
        if($mapping){
            $account['bank_system'] = $mapping->bank_system_idbank_system ;//? $mapping->attributes : null;
            $account['personne_id'] = $mapping->personne_id ;//? $mapping->attributes : null;
        }


        // 4) Retourner le compte enrichi
        return $account;
    }

    public function getBalance($number_saving_account){
        return  $this->callCore('GET', 'savings-accounts/by-code/'.$number_saving_account.'/avalaible-balance', []);
    }
    
    public function getAccountByMemberId($personne_id){

        $personne = PersonneInBankSystem::findOne(['personne_id'=>$personne_id]);
        if( isset($personne['number_saving_account'] )){
            $response = $this->callCore('GET', 'savings-accounts/by-code/'. $personne['number_saving_account'] .'', []);
            return $response['data'];
        }
        return null;
    }
    
    public static function checkSavingAccountInBankSytem($personne_id, $number_saving_account){

        $personneInBankSystem = PersonneInBankSystem::findOne(['number_saving_account'=> $number_saving_account,'personne_id'=> $personne_id]);
        if (!$personneInBankSystem) {
            throw new ServerErrorHttpException("Ce compte epargne n'est pas le votre ". $personne_id .' '. $number_saving_account .'');
        }
    }

    
    public function stats($sa_number){
        return $this->callCore(
            'GET',
            'savings-accounts/' . $sa_number . '/stats-v1',
            []
        );
    }

}
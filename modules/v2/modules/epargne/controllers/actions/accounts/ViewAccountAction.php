<?php

namespace app\modules\v2\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ServerErrorHttpException;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\EpargneAccount;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\base\CoreApiHelper;
use app\modules\v2\modules\epargne\services\CompteEpargneService;
use app\modules\v2\modules\epargne\models\DataBankOperator;
use app\modules\v2\modules\epargne\models\BankOperator;

/**
 * ViewAccountAction returns details of a single account.
 */
class ViewAccountAction extends BaseAction
{
        use CoreApiHelper;
    /**
     * GET /v2/epargne/account/savings-accounts/{number_saving_account}
     * Affiche un compte épargne unique identifié par son numéro d'épargne, enrichi du mapping PersonneInBankSystem
     *
     * @param string $number_saving_account
     * @return array|null
     * @throws ServerErrorHttpException
     */
    public function run($number_saving_account)
    {
        $cEservice = new CompteEpargneService();
        $sa =  $cEservice->getAccount($number_saving_account);
        $mapping = PersonneInBankSystem::findOne([
            'number_saving_account' => $number_saving_account,
        ]);
        $mFinanceOperator = BankOperator::findOne(['code' => BankOperator::CODE_BANK_OPERATOR_MFINANCE]);
        if($mapping && $mFinanceOperator){
            $dataBankOperator = DataBankOperator::findOne(['memberId' => $mapping->personne_id, 'bankOperatorId'=> $mFinanceOperator->id ]);
            if(!$dataBankOperator && $mapping->actor != PersonneInBankSystem::ACTOR_ASSOCIATION){
                $dataBank = new DataBankOperator();
                $dataBank->bankOperatorId = $mFinanceOperator->id;
                $dataBank->memberId = $mapping->personne_id;
                $dataBank->bankNumber = $sa['number_savings_account']; 
                $dataBank->nameReceive = $sa['customer']['first_name'] ?? '' . ' '.$sa['customer']['last_name'] ?? ''; 
                $dataBank->status = 1; 
                $dataBank->save(false);
            }

        }
        return $sa;//DataBankOperator::findOne(['code' => BankOperator::CODE_BANK_OPERATOR_MFINANCE]):





    }
}


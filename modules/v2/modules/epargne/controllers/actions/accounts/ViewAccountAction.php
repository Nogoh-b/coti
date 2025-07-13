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
        return $cEservice->getAccount($number_saving_account);
    }
}


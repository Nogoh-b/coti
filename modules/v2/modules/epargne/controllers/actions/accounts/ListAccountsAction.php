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
/**
 * ListAccountsAction lists active savings accounts.
 */
class ListAccountsAction extends BaseAction
{
    use CoreApiHelper;
        public function run()
    {
        // 1) Récupérer tous les paramètres de requête
        $params = Yii::$app->request->getQueryParams();
        $response = $this->callCore('GET', 'savings-accounts', [], $params);

        // 4) Enrichir chaque compte avec le mapping PersonneInBankSystem
        $data = $response;
        if (isset($data['items']) && is_array($data['items'])) {
            $list = $data['items'];
            $isEnvelope = true;
        } elseif (is_array($data)) {
            $list = $data;
            $isEnvelope = false;
        } else {
            return $data;
        }

        $enriched = [];
        foreach ($list['data'] as $account) {
            if (!is_array($account)) {
                $enriched[] = $account;
                continue;
            }
            $numberSA = $account['number_savings_account'] ?? null;
            $mapping = null;
            if ($numberSA) {
                $mapping = PersonneInBankSystem::find()
                    ->where(['number_saving_account' => $numberSA])
                    ->one();
            }
            if ($mapping) {
                $account['bank_system'] = $mapping->bank_system_idbank_system ?? null;//? $mapping->attributes : null;
                $account['personne_id'] = $mapping->personne_id ?? null ;//? $mapping->attributes : null;
            }

            $enriched[] = $account;
        }

        if ($isEnvelope) {
            $data['items'] = $enriched;
            return $data;
        }
        $list['data'] = $enriched;
        return $list;
    }
}


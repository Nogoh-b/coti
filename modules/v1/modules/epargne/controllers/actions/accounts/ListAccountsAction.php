<?php

namespace app\modules\v1\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ServerErrorHttpException;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;
use app\modules\v1\modules\epargne\models\PersonneInBankSystem;

/**
 * ListAccountsAction lists active savings accounts.
 */
class ListAccountsAction extends BaseAction
{

        public function run()
    {
        // 1) Récupérer tous les paramètres de requête
        $params = Yii::$app->request->getQueryParams();

        // 2) Construire manuellement la query string
        $queryString = http_build_query([
            'page'   => $params['page']   ?? 2,
            'limit'  => $params['limit']  ?? null,
            'term'   => $params['term']   ?? null,
            'fields' => isset($params['fields']) ? $params['fields'] : null,
            'exact'  => $params['exact']  ?? false,
            'from'   => $params['from']   ?? null,
            'to'     => $params['to']     ?? null,
        ]);
        // Retirer les clés null
        $queryString = implode('&', array_filter(explode('&', $queryString), function($part) {
            return strpos($part, '=&') === false && substr($part, -1) !== '=';
        }));

        // 3) Appel à l'API core
        $client = new Client([
            'baseUrl'       => Yii::$app->params['coreApiBaseUrl'],
            'requestConfig' => [
                'headers' => [
                    'Authorization' => 'Bearer ' . Yii::$app->params['coreApiToken'],
                ],
            ],
            'responseConfig' => ['format' => Client::FORMAT_JSON],
        ]);

        // Construire l'URL complet
        $url = 'savings-accounts';
        if (!empty($queryString)) {
            $url .= '?' . $queryString;
        }

        Yii::info('URL Core savings-accounts : ' . Yii::$app->params['coreApiBaseUrl'] . $url, __METHOD__);

        $request = $client->createRequest()
            ->setMethod('GET')
            ->setUrl($url);

        try {
            $response = $request->send();
        } catch (HttpClientException $e) {
            throw new ServerErrorHttpException("Erreur de connexion à l’API core : " . $e->getMessage());
        }

        if (!$response->isOk) {
            throw new ServerErrorHttpException(
                "Core a répondu {$response->statusCode} : " . json_encode($response->data)
            );
        }

        // 4) Enrichir chaque compte avec le mapping PersonneInBankSystem
        $data = $response->data;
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


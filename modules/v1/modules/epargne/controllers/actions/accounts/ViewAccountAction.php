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
 * ViewAccountAction returns details of a single account.
 */
class ViewAccountAction extends BaseAction
{
    /**
     * GET /v1/epargne/account/savings-accounts/{number_saving_account}
     * Affiche un compte épargne unique identifié par son numéro d'épargne, enrichi du mapping PersonneInBankSystem
     *
     * @param string $number_saving_account
     * @return array|null
     * @throws ServerErrorHttpException
     */
    public function run($number_saving_account)
    {
        if (empty($number_saving_account) || !is_string($number_saving_account)) {
            throw new BadRequestHttpException("Paramètre 'number_saving_account' invalide ou manquant.");
        }

        // 1) Appel à l'API core pour récupérer un compte par son numéro d'épargne
        $client = new Client([
            'baseUrl'        => Yii::$app->params['coreApiBaseUrl'],
            'requestConfig'  => [
                'headers' => [
                    'Authorization' => 'Bearer ' . Yii::$app->params['coreApiToken'],
                ],
            ],
            'responseConfig' => ['format' => Client::FORMAT_JSON],
        ]);

        // Construire l'URL endpoint en utilisant le numéro d'épargne
        $url = 'savings-accounts/by-code/' . urlencode($number_saving_account);
        Yii::info('URL Core view account by number_saving_account : ' . Yii::$app->params['coreApiBaseUrl'] . $url, __METHOD__);

        try {
            $response = $client->createRequest()
                ->setMethod('GET')
                ->setUrl($url)
                ->send();
        } catch (HttpClientException $e) {
            throw new ServerErrorHttpException('Erreur de connexion à l’API core : ' . $e->getMessage());
        }

        if (!$response->isOk) {
            throw new ServerErrorHttpException(
                "Core a répondu {$response->statusCode} : " . json_encode($response->data)
            );
        }

        // 2) Récupérer le compte retourné
        $account = $response->data;
        if (!is_array($account)) {
            // Si le format n'est pas un objet JSON
            return $account;
        }

        // 3) Enrichir avec le mapping PersonneInBankSystem basé sur code_customer = number_saving_account
        $mapping = PersonneInBankSystem::find()
            ->where(['number_saving_account' => (string)($number_saving_account), 'status' => 0])
            ->one();
        $account['data']['bank_system'] = $mapping->bank_system_idbank_system ;//? $mapping->attributes : null;
        $account['data']['personne_id'] = $mapping->personne_id ;//? $mapping->attributes : null;

        // 4) Retourner le compte enrichi
        return $account;
    }
}


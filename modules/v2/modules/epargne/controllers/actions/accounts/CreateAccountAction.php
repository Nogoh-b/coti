<?php

namespace app\modules\v2\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\components\CodeCash;
use app\modules\v2\base\CoreApiHelper;

class CreateAccountAction extends BaseAction
{
    use CoreApiHelper;

    public function run()
    {
        $body = Yii::$app->request->getBodyParams();
        if (empty($body)) {
            $body = Yii::$app->request->post();
        }
        $promo_code = Yii::$app->request->get('promo_code');         
        $commercial_code = Yii::$app->request->get('commercial_code'); 
        // 1) Validation des paramètres obligatoires
        foreach (['type_savings_account_id','bank_system_id','memberId', 'location_city_id'] as $key) {
            if (!isset($body[$key])) {
                throw new BadRequestHttpException("Paramètre manquant : {$key}");
            }
        }
        $typeId      = $body['type_savings_account_id'];
        $bankSystem  = $body['bank_system_id'];
        $personneId  = $body['memberId'];
        $locationId  = $body['location_city_id'];

        // 2) Récupérer le code_customer
        $mapping = PersonneInBankSystem::findOne([
            'personne_id'               => $personneId,
            'bank_system_idbank_system' => $bankSystem,
        ]);
        if (!$mapping) {
            throw new ServerErrorHttpException("Aucun lien trouvé pour personne_id={$personneId} et bank_system_idbank_system={$bankSystem}");
        }

        if ($mapping->number_saving_account) {
            // throw new ServerErrorHttpException("Vous avez deja un compte En ligne de la bank {$bankSystem}");
        }

        // 3) Préparer l’appel à l’API core
        $payload = [
            'customer_code'             => $mapping->code_customer,
            'type_savings_account_id'   => $typeId,
            'location_city_id'   => $locationId,
        ];
        $client = new Client([
            'baseUrl'        => Yii::$app->params['coreApiBaseUrl'],
            'requestConfig'  => ['format' => Client::FORMAT_JSON],
            'responseConfig' => ['format' => Client::FORMAT_JSON],
        ]);

        try {
            $url = 'savings-accounts/online?promo_code=' . urlencode($promo_code) . '&commercial_code=' . urlencode($commercial_code);
            $response = $client
                ->post($url, $payload)
                ->addHeaders(['Authorization' => 'Bearer '.Yii::$app->params['coreApiToken']])
                ->send();
        } catch (HttpClientException $e) {
            throw new ServerErrorHttpException("Erreur de connexion à l’API core : ".$e->getMessage());
        }

        if (!$response->isOk) {
            Yii::$app->response->setStatusCode($response->statusCode);
            return [
                'error'   => true,
                'message' => $response->data['message'] ?? 'Échec création compte externe',
                'details' => $response->data,
            ];
        }

        // 4) Récupérer et sauver number_saving_account dans le mapping
        $numberSA = $response->data['data']['number_savings_account'] ?? null;
        if ($numberSA !== null) {
            $mapping->number_saving_account = $numberSA;
            if (!$mapping->save(false, ['number_saving_account'])) {
                throw new ServerErrorHttpException(
                    'Impossible de mettre à jour number_saving_account : '
                    . json_encode($mapping->getFirstErrors())
                );
            }
        }
        $sA =$response->data['data'];
        return $sA;
        $description = $sA['customer']['first_name'] . ' '.$sA['customer']['last_name'];
        $code_cash = CodeCash::getCodeCash($sA['number_savings_account'] , $description,'10000000',Yii::getAlias('@categoryEpargneMfinances'));
        $responseSA = $this->callCore('GET', 'savings-accounts/'. $sA['id'] .'/upadate-code-cash/'. $code_cash, [], []);


        return $responseSA;

        // 4) Création locale de EpargneAccount
        /** @var \app\modules\v2\modules\epargne\models\EpargneAccount $model */
        /*$model = new $this->modelClass();
        $model->memberId               = $personneId;
        $model->bank_system_id         = $bankSystem;
        $model->codeCustomer           = $mapping->code_customer;
        $model->type                   = $typeId;
        $model->status                 = 1; // actif
        // si l’API renvoie un numéro ou un identifiant de compte :
        if (isset($response->data['account_number'])) {
            $model->bankNumber = $response->data['account_number'];
        }

        if ($model->save()) {
            Yii::$app->response->setStatusCode(201);
            return $model;
        }

        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Échec création du compte local pour une raison inconnue.');
        }
        return $model;*/
    }
}

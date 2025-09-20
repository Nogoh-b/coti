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
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
use app\modules\v2\modules\member\models\Personne;

class CreateAccountAction extends BaseAction
{
    use CoreApiHelper;
   /** @var EpargneTransactionService */
    private $txService;

    public function init()
    {
        parent::init();
        $this->txService = new EpargneTransactionService();
    }
    public function run()
    {
        $body = Yii::$app->request->getBodyParams();
        if (empty($body)) {
            $body = Yii::$app->request->post();
        }
        // $code_cash = CodeCash::getCodeCash($body['number_savings_account'] , $body['description'],'10000000',Yii::getAlias('@categoryEpargneMfinances'));
        // return $code_cash;
        $promo_code = Yii::$app->request->get('promo_code');         
        $commercial_code = Yii::$app->request->get('commercial_code'); 
        // 1) Validation des paramètres obligatoires
        foreach (['type_savings_account_id','bank_system_id','memberId'] as $key) {
            if (!isset($body[$key])) {
                throw new BadRequestHttpException("Paramètre manquant1 : {$key}");
            }
        }
        $typeId      = $body['type_savings_account_id'];
        $bankSystem  = $body['bank_system_id'];
        $personneId  = $body['memberId'];
        $locationId  = $body['location_city_id'] ?? null;
        $customer =  $this->createCustomer($personneId, $bankSystem);

        // 2) Récupérer le code_customer
        $mapping = PersonneInBankSystem::findOne([
            'personne_id'               => $personneId,
            'bank_system_idbank_system' => $bankSystem,
        ]);
        /*if (!$mapping) {
            throw new ServerErrorHttpException("Aucun lien trouvé pour personne_id={$personneId} et bank_system_idbank_system={$bankSystem}");
        }*/

        if ($mapping->number_saving_account) {
            throw new ServerErrorHttpException("Vous avez deja un compte En ligne de la bank {$bankSystem}");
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
        $description = $sA['customer']['first_name'] . ' '.$sA['customer']['last_name'];
        $code_cash = CodeCash::getCodeCash($sA['number_savings_account'] , $description,'10000000',Yii::getAlias('@categoryEpargneMfinances'));
        $responseSA = $this->callCore('GET', 'savings-accounts/'. $sA['id'] .'/upadate-code-cash/'. $code_cash, [], []);


        return $responseSA;


    }

    public function createCustomer($id, $bankSystemId){
        $personne = Personne::findOne($id);
        if (!$personne) {
            throw new NotFoundHttpException("Personne #{$id} introuvable.");
        }
        $payload = [
            'first_name'        => $personne->first_name,
            'last_name'         => $personne->name,
            'branch_id'         => $personne->branch_id ?? null,
            'number_phone_1'    => $personne->phone1,
            'number_phone_2'    => $personne->phone2,
            'email'             => $personne->user->email,
            'nui'               => $personne->nui ?? null,
            'rccm'              => $personne->rccm ?? null,
            'birthday'          => Yii::$app->formatter->asDate($personne->birth_day, 'php:Y-m-d'),
            'location_city_id'  => $personne->location_city_id ?? 1,
            'type_customer_id'  => $personne->type_customer_id ?? 1,
        ];

        $response = $this->callCore('POST', 'customer', $payload);

        //  Vérifier unicité de la liaison
        $existing = PersonneInBankSystem::findOne([
            'personne_id' => $personne->id,
            'bank_system_idbank_system' => $bankSystemId,
        ]);

        if ($existing) {
            // Si déjà lié, on renvoie simplement l'enregistrement existant
            Yii::$app->response->setStatusCode(200);
            return [
                'message' => 'Mapping déjà existant',
                'mapping' => $existing->attributes,
            ];
        }       

        //  Enregistrement dans PersonneInBankSystem
        $coreData = $response['data'];
        $mapping = new PersonneInBankSystem();
        $mapping->personne_id               = $personne->id;
        $mapping->bank_system_idbank_system = $bankSystemId;
        // Suppose que l'API renvoie "customer_code"
        $mapping->code_customer             = $coreData['customer_code'] ?? ($coreData['code_customer'] ?? '');
        $mapping->date                      = date('Y-m-d H:i:s');
        if (!$mapping->save()) {
            // Si la sauvegarde échoue, on retourne une 500 avec les erreurs
            throw new ServerErrorHttpException('Impossible d’enregistrer le lien Personne↔BankSystem : '
                . json_encode($mapping->getFirstErrors()));
        }
        
        Yii::$app->response->setStatusCode(201);
        return $response['data'];               
    }
}

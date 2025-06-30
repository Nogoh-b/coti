<?php

namespace app\modules\v1\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\member\models\Personne;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v1\modules\epargne\models\PersonneInBankSystem;

/**
 * Validate a KYC document.
 */
class ValidateAction extends BaseAction
{
    public function run($id, $documentId)
    {

        $model = $this->modelClass::findOne([
            'personneId' => $id,
            'documentId' => $documentId
        ]);
        if (!$model) {
            throw new NotFoundHttpException("KYC document not found: $documentId for account $id");
        }
        // return Personne::findOne([
        //     'id' => 7,
        // ]);
        // return $this->createCustomer($id, 1);
        if ($model->status !== 0) {
            throw new ServerErrorHttpException('Only pending documents can be validated.');
        }

        // passe le document à validé
        $model->status = 1;
        if (!$model->save(false, ['status'])) {
            throw new ServerErrorHttpException('Failed to validate KYC document.');
        }

        // vérifie combien de types ont le statut validé pour ce compte + banque
        $totalTypes = ['front_cni','back_cni','selfie'];
        $validatedCount = $this->modelClass::find()
            ->where([
                'personneId'               => $id,
                'bank_system_idbank_system'=> $model->bank_system_idbank_system,
                'status'                   => 1
            ])
            ->andWhere(['in', 'document_type_name', $totalTypes])
            ->count();

        if ($validatedCount === count($totalTypes)) {
            // return ['Document validated. Continue to CoreBanking.'];
            return $this->createCustomer($id, $model->bank_system_idbank_system );
        } else {
            // tous les types sont validés => on peut déclencher l'étape CoreBanking
            // TODO: appeler votre service ici
        }

        return $model;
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
        $client = new Client([
            'baseUrl' => Yii::$app->params['coreApiBaseUrl'],  // ex. "https://core.example.com/v1/"
            'requestConfig'  => ['format' => Client::FORMAT_JSON],
            'responseConfig' => ['format' => Client::FORMAT_JSON],
        ]);
        try {
            $response = $client
                ->post('customer', $payload)   // endpoint : POST /customers
                ->addHeaders(['Authorization' => 'Bearer '.Yii::$app->params['coreApiToken']])
                ->send();
        } catch (HttpClientException $e) {
            throw new ServerErrorHttpException("Erreur de connexion à l’API core : " . $e->getMessage());
        }

        if (!$response->isOk) {
            Yii::$app->response->setStatusCode($response->statusCode);
            return [
                'error'   => true,
                'message' => $response->data['message'] ?? 'Erreur lors de la synchronisation',
                'details' => $response->data,
            ];
        }
         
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
        $coreData = $response->data;
        $mapping = new PersonneInBankSystem();
        $mapping->personne_id               = $personne->id;
        $mapping->bank_system_idbank_system = $bankSystemId;
        // Suppose que l'API renvoie "customer_code"
        $mapping->code_customer             = $coreData['data']['customer_code'] ?? ($coreData['data']['code_customer'] ?? '');
        $mapping->date                      = date('Y-m-d H:i:s');
        if (!$mapping->save()) {
            // Si la sauvegarde échoue, on retourne une 500 avec les erreurs
            throw new ServerErrorHttpException('Impossible d’enregistrer le lien Personne↔BankSystem : '
                . json_encode($mapping->getFirstErrors()));
        }
        
        Yii::$app->response->setStatusCode(201);
        return $response->data;               
    }
}


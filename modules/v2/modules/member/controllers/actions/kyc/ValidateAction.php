<?php

namespace app\modules\v2\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\member\models\Personne;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\modules\member\models\DocumentKyc;
use app\modules\v2\base\CoreApiHelper;
use app\modules\v2\components\Filemanager;
use app\modules\v2\modules\account\models\Image;

/**
 * Validate a KYC document.
 */
class ValidateAction extends BaseAction
{
    use CoreApiHelper;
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

        //  Vérifier unicité de la liaison
        $existing = PersonneInBankSystem::findOne([
            'personne_id' => $id,
            'bank_system_idbank_system' => $model->bank_system_idbank_system,
        ]);

        if ($existing) {
            throw new ServerErrorHttpException('Vous avez deja un compte epargne.');
        }  



        if ($validatedCount === count($totalTypes)) {
            $customer =  $this->createCustomer($id, $model->bank_system_idbank_system );
            $docs = DocumentKyc::getPersonneDocsValidate($id);
            foreach ($docs as $key => $doc) {
                $filePath =  Yii::getAlias('@PathFilesOutUpload') . $doc->file;
                $customer_id  = $customer['id'];
                $tmpFile =  Filemanager::getFileFromUrl($filePath);
                $this->callCoreMultipartCurlV1(
                                'POST',
                                'customers/'.$customer_id.'/add-document',
                                ['document_type_id' => Yii::getAlias('@'. $doc['document_type_name']), 'status' => 1],
                                'file',
                                $tmpFile['file'] // on injecte directement le fichier externe
                            );
                @unlink($tmpFile['file']['path']);
                // return $this->callCore('POST', 'customers/'.$customer_id.'/add-document', ['document_type_id' => 2, 'file' => $file['content'] ]);

            }
            /*$personne = Personne::findOne(21);
            $pic = '';
            $image =  $personne->user->getImagesFormat(Image::TYPE_IMAGE_LOGO);
            if(isset($image['mobile'][0]))
             $pic = Yii::getAlias('@PathFilesOutSend') . $image['mobile'][0];
             if($pic != ''){
                $filePath =  Yii::getAlias('@PathFilesOutSend') . $doc->file;
                $customer_id  = $customer['id'];
                $tmpFile =  Filemanager::getFileFromUrl($filePath);
                $this->callCoreMultipartCurlV1(
                                'POST',
                                'customers/'.$customer_id.'/add-document',
                                ['document_type_id' => Yii::getAlias('@pic'), 'status' => 1],
                                'file',
                                $tmpFile['file'] // on injecte directement le fichier externe
                            );
                @unlink($tmpFile['file']['path']);
             }
            */
            
            return $customer;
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


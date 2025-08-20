<?php

namespace app\modules\v2\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\base\CoreApiHelper;
use app\modules\v2\modules\member\models\DocumentKyc;
use app\modules\v2\components\Filemanager;

class KycSyncCotiCoreAction extends BaseAction
{
    use CoreApiHelper;
    public function run()
    {
      /*  // 1️⃣ Récupérer les codes clients à synchroniser
        $codes = PersonneInBankSystem::findCodesWithIncompleteValidatedKyc(
            ['front_cni', 'back_cni', 'selfie']
        );

        if (empty($codes)) {
            return ['message' => 'Aucun client à synchroniser.'];
        }

        // 2️⃣ Préparer les paramètres à envoyer au Core API
        $params = [
            'items' => $codes
        ];
        // return $codes;*/

        // 3️⃣ Appeler le Core API
        $response = $this->callCore(
            'GET',
            'customer/kyc/missing', // endpoint côté Core
            []
        );
        $a = array();
        foreach ($response ['data']as $key => $value) {
            // return $value['customer_code'];
            $mapping = PersonneInBankSystem::findOne([
                'code_customer' => $value['customer_code']
            ]);
            if(!isset($mapping))
                continue;
            $docs = DocumentKyc::getPersonneDocsValidate($mapping->personne_id);

            foreach ($docs as $key => $doc) {
                $filePath =  Yii::getAlias('@PathFilesOutUpload') . $doc->file;
                $customer_id  = $value['id'];
                $tmpFile =  Filemanager::getFileFromUrl($filePath);
                if(!isset($tmpFile))
                    continue;
                $this->callCoreMultipartCurlV1(
                                'POST',
                                'customers/'.$customer_id.'/add-document',
                                ['document_type_id' => Yii::getAlias('@'. $doc['document_type_name']), 'status' => 1, 'strict' => false ],
                                'file',
                                $tmpFile['file'] // on injecte directement le fichier externe
                            );
                @unlink($tmpFile['file']['path']);
                // return $this->callCore('POST', 'customers/'.$customer_id.'/add-document', ['document_type_id' => 2, 'file' => $file['content'] ]);

            }
            
        }
        try {
        } catch (\Throwable $e) {
            throw new ServerErrorHttpException(
                'Erreur lors de la synchronisation KYC : ' . $e->getMessage()
            );
        }
        return $a;

        // 4️⃣ Retourner la réponse du Core API
        return $response['data'];
    }
}

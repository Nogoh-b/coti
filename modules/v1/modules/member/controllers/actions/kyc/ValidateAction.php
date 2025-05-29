<?php

namespace app\modules\v1\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;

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
            return ['Document validated. Continue to CoreBanking.'];
            // tous les types sont validés => on peut déclencher l'étape CoreBanking
            // TODO: appeler votre service ici
        }

        return $model;
    }
}


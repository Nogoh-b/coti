<?php

namespace app\modules\v2\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\components\Filemanager;
use app\components\DateManager;

/**
 * Upload a new KYC document (front_cni, back_cni, selfie).
 */
class UploadAction extends BaseAction
{
    public function run($id)
    {
        $type = Yii::$app->request->post('document_type_name');
        $bankSystemId = Yii::$app->request->post('bank_system_idbank_system');
        $force = Yii::$app->request->post('force');

        // Only allow resubmission if previously rejected
        $existing = $this->modelClass::findOne([
            'document_type_name'     => $type,
            'bank_system_idbank_system' => $bankSystemId,
            'personneId' => $id,
            'status' => 0
        ]);
        if ($existing ) {
            if( !isset($force) ) 
                throw new ServerErrorHttpException("Document type '{$type}' already submitted and not rejected.");
            return $existing;
        }

        $model = new $this->modelClass();
        $model->personneId               = $id;
        $model->bank_system_idbank_system = $bankSystemId;
        $model->document_type_name       = $type;

        // Generate a unique name for the file
        $uniqueName = Yii::$app->security->generateRandomString();

        if ($data = Filemanager::UploadSimpleFile(
            Yii::getAlias('@PathFiles'),
            Yii::getAlias('@PathDocsEnterprise'),
            'file',
            $uniqueName
        )) {
            $model->file      = $data['name'];
            $model->file_size = $data['file_size'];
            $model->createdAt = DateManager::dateNowDateTime();
            $model->status    = $force ?? 0;
        } else {
            // return $data.' ' .Yii::getAlias('@PathFiles').' ' . Yii::getAlias('@PathDocsEnterprise');
            throw new ServerErrorHttpException('Failed to upload file via Filemanager.');
        }

        if ($model->save()) {
            Yii::$app->getResponse()->setStatusCode(201);
            return $model;
        }
        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to upload KYC document for unknown reasons.');
        }
        return $model;
    }
}

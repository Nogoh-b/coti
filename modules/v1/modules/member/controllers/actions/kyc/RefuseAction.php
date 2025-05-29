<?php

namespace app\modules\v1\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
/**
 * Refuse a KYC document.
 */
class RefuseAction extends BaseAction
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
            throw new ServerErrorHttpException('Only pending documents can be refused.');
        }
        $model->status = 2;
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to refuse KYC document.');
    }
}
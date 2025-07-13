<?php

namespace app\modules\v2\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
/**
 * View a specific KYC document.
 */
class ViewAction extends BaseAction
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
        return $model;
    }
}


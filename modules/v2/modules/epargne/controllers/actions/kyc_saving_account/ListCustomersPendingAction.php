<?php

namespace app\modules\v2\modules\epargne\controllers\actions\kyc_saving_account;

use app\modules\v2\base\BaseAction;
use app\modules\v2\base\CoreApiHelper;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ServerErrorHttpException;

class UploadAction extends BaseAction
{
    use CoreApiHelper;

    public function run($id)
    {
        $file = Yii::$app->request->getUploadedFile('file');
        if (!$file) {
            throw new BadRequestHttpException('Fichier KYC manquant.');
        }
        $path = Yii::getAlias('@uploads/kyc/') . $file->name;
        if (!$file->saveAs($path)) {
            throw new ServerErrorHttpException('Échec de l\'upload du fichier.');
        }
        return $this->callCore('POST', 'kyc/documents/' . urlencode($id) . '/upload', ['file_path' => $path]);
    }
}
<?php

namespace app\modules\v1\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;

/**
 * List validated KYC documents for an account.
 */
class ValidatedAction extends BaseAction
{
    public function run($id)
    {
        $query = $this->modelClass::find()
            ->where(['personneId' => $id, 'status' => 1]);
        return $this->prepareDataProvider($query);
    }
}

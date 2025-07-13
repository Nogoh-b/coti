<?php

namespace app\modules\v2\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;

/**
 * List refused KYC documents for an account.
 */
class RefusedAction extends BaseAction
{
    public function run($id)
    {
        $query = $this->modelClass::find()
            ->where(['personneId' => $id, 'status' => 2]);
        return $this->prepareDataProvider($query);
    }
}

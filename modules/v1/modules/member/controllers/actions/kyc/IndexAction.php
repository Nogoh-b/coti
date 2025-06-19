<?php

namespace app\modules\v1\modules\member\controllers\actions\kyc;

use app\modules\v1\modules\member\models\Personne;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;

/**
 * List all KYC documents for an account.
 */
class IndexAction extends BaseAction
{
    public function run($id)
    {
        // return [];
        $datas = Personne::findOne(['id'=>1]) ;
        return $datas;
        $query = $this->modelClass::find()
            ->where(['personneId' => $id]);
        return $this->prepareDataProvider($query);
    }
}


<?php

namespace app\modules\v1\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
/**
 * Return KYC statistics for an account (validated, refused, missing counts).
 */
class KycStatsAction extends BaseAction
{
    public function run($id)
    {
        // count by status
        $counts = [
            'validated' => $this->modelClass::find()->where(['personneId' => $id, 'status' => 1])->count(),
            'refused'   => $this->modelClass::find()->where(['personneId' => $id, 'status' => 2])->count(),
        ];
        // total expected document types
        $totalTypes = ['front_cni','back_cni','selfie'];
        $counts['required'] = count($totalTypes) ;//- ($counts['validated'] + $counts['refused']);
        return $counts;
    }
}


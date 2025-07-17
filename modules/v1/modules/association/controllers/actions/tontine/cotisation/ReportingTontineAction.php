<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\Tontines;
use Yii;
use yii\web\NotFoundHttpException;

class ReportingTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {

        $model=Tontines::findOne(['id'=>$id]) ;

        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "Request pay doesn't exist "));
        }
        return $model->generatePdfStepTontineByMemberAll();
    }
}

<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class GetTransactionLimiteAction extends \app\modules\v1\base\BaseAction
{
    public function run($id,$is_page,$date_start_recent, $date_end_recent)
    {
        $model= $this->modelClass::find()->orWhere(['id'=>$id])->one();
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "This Projects doesn't exist  ". $id));
        }
        if($is_page=='true'){
            return $this->PrepareDataProvider($model->getPayerTontinesLimitDate($date_start_recent, $date_end_recent));
            
        }
        return $model->getPayerTontinesLimitDate($date_start_recent, $date_end_recent)->all();
    }
}

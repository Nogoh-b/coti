<?php

namespace app\modules\v1\modules\epargne\controllers\actions\projet;

use Yii;
use yii\web\NotFoundHttpException;
class GetTransactionLimiteAction extends \app\modules\v1\base\BaseAction
{
    public function run($id,$date_start_recent, $date_end_recent,$perpage)
    {
        $model= $this->modelClass::find()->orWhere(['id'=>$id])->one();
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "This project doesn't exist  ". $id));
        }
        if($perpage){
            return $this->PrepareDataProvider($model->PayerEpargneLimitDate($date_start_recent, $date_end_recent));
        }else{
            return $model->PayerEpargneLimitDate($date_start_recent, $date_end_recent)->all();
        }
    }
}

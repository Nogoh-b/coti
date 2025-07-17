<?php

namespace app\modules\v1\modules\association\controllers\actions\databank;


use yii\web\NotFoundHttpException;
use Yii;
class IndexProviderAction extends \app\modules\v1\base\BaseAction
{
    public function run($status)
    {
        //$model= $this->modelClass::find();
        $model= $this->modelClass::find()->orWhere(['status'=>$status]);
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "Data  doesn't exist "));
        }
        //return $model ;
		return $this->PrepareDataProvider($model);
    }
}

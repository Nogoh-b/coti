<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class IndexAction extends \app\modules\v1\base\BaseAction
{
    public function run($status)
    {
        //$model= $this->modelClass::find();
        $model= $this->modelClass::find()->orWhere(['status'=>$status,'visibility'=>1]);
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "Associations doesn't exist "));
        }
        //return $model ;
		return $this->PrepareDataProvider($model);
    }
}

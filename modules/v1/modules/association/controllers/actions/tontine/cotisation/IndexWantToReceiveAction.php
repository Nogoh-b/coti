<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\WantToPayReceiveTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class IndexWantToReceiveAction extends \app\modules\v1\base\BaseAction
{
    public function run($status)
    {
        $model= WantToPayReceiveTontine::find()->where(['status'=>$status])->orderBy("createdAt DESC");
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "Request pay doesn't exist "));
        }
        //return $model ;
		return $this->PrepareDataProvider($model);
    }
}

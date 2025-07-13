<?php

namespace app\modules\v2\modules\association\controllers\actions;

use app\modules\v2\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class IndexPendingAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        $model= $this->modelClass::find()->orWhere(['status'=>0]);
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "Associations doesn't exist "));
        }
        //return $model ;
		return $this->PrepareDataProvider($model);
    }
}

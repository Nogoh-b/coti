<?php

namespace app\modules\v1\modules\member\controllers\actions;

use Yii;
use yii\web\NotFoundHttpException;
class ViewAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model= $this->modelClass::find()->orWhere(['id'=>$id])->orWhere(['code'=>$id])->one();
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "This member doesn't exist  ". $id));
        }
        return $model;
    }
}

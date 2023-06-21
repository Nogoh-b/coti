<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class GetMembreAction extends \app\modules\v1\base\BaseAction
{
    public function run($code=null)
    {
        $model= $this->modelClass::find()->orWhere(['id'=>Yii::$app->user->id])->orWhere(['code'=>$code])->one();
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "This Association doesn't exist  ". $id));
        }
        return $model->getMembersAll()->all();
    }
}

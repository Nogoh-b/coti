<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class MemberWithDataAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model= $this->modelClass::find()->orWhere(['id'=>$id])->one();
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "This Projet doesn't exist  ". $id));
        }
        return $model->getMembersWithDataPayment();
    }
}

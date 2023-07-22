<?php

namespace app\modules\v1\modules\account\controllers\actions\user;


use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\actors\models\Actor;
use app\modules\v1\modules\institutions\models\Institution;

/**
 * Class ViewAction
 * @package app\modules\v1\modules\account\controllers\actions\user
 */
class DesableAction extends \yii\rest\ViewAction
{
    public function run($id)
    {
        $model = User::find()->orWhere(['id'=>$id])->orWhere(['token'=>$id])->orWhere(['username'=>$id])->one();
        $model->status = User::STATUS_DELETED;
        return $model->save();
    }
}

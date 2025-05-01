<?php

namespace app\modules\v1\modules\account\controllers\actions\user;


use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\actors\models\Actor;
use app\modules\v1\modules\institutions\models\Institution;

/**
 * Class ViewAction
 * @package app\modules\v1\modules\account\controllers\actions\user
 */
class SendActiveAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $model = User::find()->orWhere(['id'=>\Yii::$app->user->id])->one();
        $model->status = User::STATUS_ACTIVE;
        return $model->save(false);
    }
}

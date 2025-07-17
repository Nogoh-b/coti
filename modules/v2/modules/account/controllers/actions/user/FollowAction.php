<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use app\modules\v2\modules\actors\models\FollowUser;
use Yii;

class FollowAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        $user_target_id = Yii::$app->request->getBodyParam('user_target_id');
        $status = Yii::$app->request->getBodyParam('is_follow');
            if ($data=FollowUser::ifFollow($user_target_id)){
                $model =$data;
            }else{
                $model = new FollowUser();
            }
            //load user post data
            $model->attributes =  \Yii::$app->request->post();
            $model->status = $status ? FollowUser::STATUS_FOLLOW : FollowUser::STATUS_NOFOLLOW;
            if (!$model->validate()){
                return $model->errors;
            }
            return $model->save() ? true : false;
        return true;
    }
}

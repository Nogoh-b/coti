<?php

namespace app\modules\v1\modules\account\controllers\actions;

use app\modules\v1\modules\account\models\AccessToken;
use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\account\models\UserOfficial;
use Yii;

/**
 * Class SetAccesstokenAction
 * @package app\modules\v1\modules\account\controllers\actions
 * @author hugues cédric ngbwahugues@gmail.com
 * @copyright Mendolearn Ltd
 * @version v1.0.0
 */
class SetAccesstokenAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
       if(Yii::$app->user->id==User::MENDOLEARN_ACCOUNT){
            $user= User::find()->all();
            foreach ($user as $value){
                $model= new AccessToken();
                $model->user_id=$value->id;
                $model->token= $value->access_token;
                $model->expires_at=$value->expires_at;
                $model->save(false);
            }
            return true;
        }
        $this->forbidden();
    }
}

<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use app\modules\v2\modules\account\models\AccessToken;
use app\modules\v2\modules\account\models\AuthToken;
use Yii;

class refreshTokenAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        $headers = Yii::$app->request->headers;
        $x_auth = $headers->get('X-Auth');
        if ($headers->has('X-Auth')){
            if(AuthToken::ifValideToken($x_auth)){
                $accessToken= AccessToken::createAccesstoken(\Yii::$app->user->id);
                return $accessToken;
            }
        }
        return false;
    }
      
    
}

<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use app\modules\v1\modules\account\models\AccessToken;
use Yii;


class LogoutAction extends \app\modules\v1\base\BaseAction
{

    /**
     * Fonction pour se déconnecter de l'API: Ceci en suppriment le Token encours 
    * @return arrayJson Valeur de l'état True ou False 
    * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
    * @version V1.0.0
    * @copyright (c) 2019, www.mendolearn.com
     */
    public function run()
    {
        $user = \Yii::$app->user->identity;
        if (Yii::$app->user->logout()){
            $modelAccessToken= AccessToken::findOne(['user_id'=>$user->id]);
            $modelAccessToken->unsetAccesstoken();
            return Yii::t('app', "Logged out successfully.");
        }
        /*if (Yii::$app->user->logout() && $user->unsetAccessToken())
        {
            return Yii::t('app', "Logged out successfully.");
        } */
        $this->serverError('Failed to logout for unknown reason.');
    }
    
    
    
}

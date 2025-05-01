<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use Yii;
use app\modules\v1\modules\account\models\LoginForm;


class LoginAction extends \app\modules\v1\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new LoginForm();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
            
           $user = $model->login();
            if (!$user) {
                // envoie du mail
                $this->serverError();
            }
            return $user ;
        }
        return $model;    
    }
      
    
}

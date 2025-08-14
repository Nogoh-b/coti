<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use app\modules\v2\modules\account\models\LoginDesableForm;
use Yii;
use app\modules\v2\modules\account\models\LoginForm;


class LoginDesableAction extends \app\modules\v2\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new LoginDesableForm();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
           $user = $model->loginDesable();
           
            if (!$user) {
                // envoie du mail
                $this->serverError();
            }
            return $user ;
        }
        return $model;    
    }
      
    
}

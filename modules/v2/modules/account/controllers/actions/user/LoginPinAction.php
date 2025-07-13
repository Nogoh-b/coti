<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use Yii;
use app\modules\v2\modules\account\models\LoginForm;


class LoginPinAction extends \app\modules\v2\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new LoginForm();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
            
            return $model->generateTokenNumber();
            
        }
        return $model;    
    }
      
    
}

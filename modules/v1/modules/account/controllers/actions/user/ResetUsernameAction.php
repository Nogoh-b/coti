<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use Yii;
use app\modules\v1\modules\account\models\UsernameResset;

class ResetUsernameAction extends \app\modules\v1\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new UsernameResset();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
            if ($model->resetUsername() ) {return TRUE ; }
            $this->serverError();
        }
        return $model;  
    }
      
    
}

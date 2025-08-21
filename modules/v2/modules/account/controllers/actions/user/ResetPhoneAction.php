<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use Yii;
use app\modules\v2\modules\account\models\PhoneResset;

class ResetPhoneAction extends \app\modules\v2\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new PhoneResset();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
            if($model->resetPhone()){return true;}
            $this->serverError();
        }
        return $model;  
    }
      
    
}

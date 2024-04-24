<?php

namespace app\modules\v1\modules\epargne\controllers\actions\bank;

use app\modules\v1\modules\epargne\models\DataBankOperator;

class CheckPinAccessBankAction extends \app\modules\v1\base\BaseAction
{
    
    public function run($token) 
    {
        /*@var $model Model*/
        $model = new DataBankOperator();
        if(!$model->findByPinNumber($token)){
            $model->addErrors(['Token cannot be blank or invalid.']);
            return $model;
        }
        $model->status = 1 ;
        $model->pinAccess = NULL ;

        return  $model->save();
    }
      
    
}

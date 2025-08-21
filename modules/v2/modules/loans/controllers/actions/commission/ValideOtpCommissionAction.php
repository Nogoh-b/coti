<?php

namespace app\modules\v2\modules\loans\controllers\actions\loans;

use app\modules\v2\modules\loans\models\Commission;
use Yii;

class ValideOtpCommissionAction extends \app\modules\v2\base\BaseAction
{
    public function run($pin,$id) 
    {
        /*@var $model Model*/
        $model = Commission::findOne(['id'=>$id,'OtpToken'=>$pin,'status'=>0]);
        
        if($model=== null){
            return $this->notFound("Token cannot be blank or invalid.");
        }
        $model->status = 1 ;
        $model->OtpToken = NULL ;
        
        return  $model->save(false);
    }
      
}
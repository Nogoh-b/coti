<?php

namespace app\modules\v1\modules\epargne\controllers\actions\bank;

use app\modules\v1\modules\epargne\models\DataBankOperator;
use Yii;

class CheckPinAccessBankAction extends \app\modules\v1\base\BaseAction
{
    
    public function run($token,$operator) 
    {
        /*@var $model Model*/
        $model = DataBankOperator::findOne(['memberId'=>Yii::$app->user->id,'bankOperatorId'=>$operator,'pinAccess'=>$token,'status'=>0]);
        
        if($model=== null){
            return $this->notFound("Token cannot be blank or invalid or this Data Ban valided.");
        }
        $model->status = 1 ;
        $model->pinAccess = NULL ;

        /*$modelOld = DataBankOperator::findByStatus($model->bankOperatorId,1);
        if($modelOld!= null){
            $modelOld->status = 0; 
            $modelOld->save(false);
        }*/
        return  $model->save(false);
    }
      
    
}

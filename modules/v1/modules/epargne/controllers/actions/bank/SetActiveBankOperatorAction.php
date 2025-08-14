<?php

namespace app\modules\v1\modules\epargne\controllers\actions\bank;

use app\modules\v1\modules\epargne\models\BankOperator;
use Yii;

class SetActiveBankOperatorAction extends \app\modules\v1\base\BaseAction
{
    
    public function run($id) 
    {
        /*@var $model Model*/
        $model = BankOperator::findOne(['id'=>$id]);
       if($model=== null){
        return $this->notFound("This id is invalid or not valid !");
        } 
        $model->status = $model->status ==1 ? 0 : 0 ;
        if($model->save(false)){
            return true;
        }
        return $this->serverError();
    }
      
    
}

<?php

namespace app\modules\v1\modules\epargne\controllers\actions\bank;

use app\modules\v1\modules\epargne\models\DataBankOperator;
use Yii;

class SetDefaultDataBankAction extends \app\modules\v1\base\BaseAction
{
    
    public function run($id) 
    {
        /*@var $model Model*/
        $model = DataBankOperator::findOne(['memberId'=>Yii::$app->user->id,'id'=>$id,'status'=>1]);
        
        if($model=== null){
            return $this->notFound("This id is invalid or not valid !");
        }
        $model->dataDefault = 1 ;
        return  $model->save(false);
    }
      
    
}

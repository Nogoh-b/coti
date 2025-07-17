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
        $currentModel=  DataBankOperator::findOne(['memberId'=>Yii::$app->user->id,'dataDefault'=>1,'status'=>1]);
        if($currentModel!= null){
            $currentModel->dataDefault = 0;
            $currentModel->save(false);
        }
        //desable all databank operator WHERE DEFAULT =1
       /* DataBankOperator::updateAll([
                'status'=> 1,
                'dataDefault'=>1,
                'memberId'=>Yii::$app->user->id,
            ], 
            'dataDefault=0'
        );*/
        $model->dataDefault = 1 ;
        if($model->save(false)){
            // send mail to information
            //
            return true;
        }
        return $this->serverError();
    }
      
    
}

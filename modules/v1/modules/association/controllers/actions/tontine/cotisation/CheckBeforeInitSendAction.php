<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\StepTontine;
use Yii;
use app\modules\v1\modules\association\models\Tontines;

class CheckBeforeInitSendAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model =  Tontines::findOne(['id'=>$id]) ;
        if($model == null){
        return $this->notFound("This Project not found : ".$id);

        }
        $modelActiveStep = StepTontine::getEndModel($id);
        if($modelActiveStep->numberByRound >1){
            return $model->statsManyTransactionsAmountNoSendReceive();
        }else{
            return $model->statsTransactionsAmountNoSendReceive();
        }
        

    }
}

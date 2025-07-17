<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\Tontines;
use app\modules\v1\modules\association\models\StepTontine;
use app\components\DateManager;
use Yii;

class StartCotisationAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model=Tontines::findOne(['id'=>$id]) ;
        if ($model == NULL ){
            return $this->notFound("This object  not found ");
        }
        $countMember = $model->getMemberProjets()->count();
        if(StepTontine::canStartStepPrivateTontine($id)){
            $model->totalTarget =  $model->totalAmount * $countMember ;
            $model->is_open = 0 ;
            if($model->save(false)){
                return true ;
            }

        }else{
            return $this->notFound("This cotisation  don't have member or No step : if you want to start it add member an Step");
        }
    }
}

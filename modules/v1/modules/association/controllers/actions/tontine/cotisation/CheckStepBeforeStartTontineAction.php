<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\components\StringManager;
use Yii;
use app\modules\v1\modules\association\models\Tontines;

class CheckStepBeforeStartTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run($number,$id)
    {
        $model =  Tontines::findOne(['id'=>$id]) ;

        if($model == null){
        return $this->notFound("This Project not found : ".$id);

        }

        return $model->checkNumberRoundByStep($number);

    }
}

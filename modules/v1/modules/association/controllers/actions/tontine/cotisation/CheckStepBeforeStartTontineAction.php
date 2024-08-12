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

        //get Member in this projet
        $members = $model->getMemberProjets()->count();
         

        return [
            'NUMBER_MEMBER_TOTAL'=> $members,
            'NUMBER_MEMBER_BY_STEP'=> $number,
            'NUMBER_STEP'=> ceil($members/$number)
        ];

    }
}

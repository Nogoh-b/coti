<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use Yii;
use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\Tontines;

class OrganizeOrderAlphaTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $tontine = Tontines::findOne(['id'=>$id]);
        if($tontine!= null){
            return $tontine->setProgrammationOrderReceiveTontine();
        }
        return $this->notFound("This project don't exist ");
        
    }
}

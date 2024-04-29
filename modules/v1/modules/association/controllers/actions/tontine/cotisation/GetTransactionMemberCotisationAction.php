<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\Tontines;

use Yii;

class GetTransactionMemberCotisationAction extends \app\modules\v1\base\BaseAction
{
    public function run($tontine,$step,$member)
    {
        $tontine = Tontines::findOne(['id'=>$tontine]);
        if($tontine!= null){
            return $this->PrepareDataProvider($tontine->getPayerTontinesSendReceiveStepMemberNoPay($step,$member));
        }else{
            return $this->notFound("This ressources don't exist : tontine");
        }

    }
}

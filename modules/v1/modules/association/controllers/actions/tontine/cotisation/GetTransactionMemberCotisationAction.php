<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\Tontines;

use Yii;

class GetTransactionMemberCotisationAction extends \app\modules\v1\base\BaseAction
{
    public function run($tontine,$step)
    {
        $tontine = Tontines::findOne(['id'=>$tontine]);
        if($tontine!= null and $tontine->is_tontine==1){
            $member = MemberProjet::getNextMember($tontine);
            if($member == null){
                $this->notFound("This ressources don't have next member");
            }
            return $this->PrepareDataProvider($tontine->getPayerTontinesSendReceiveStepMemberNoPay($step,$member->id,$member->memberPlace));
        }else{
            return $this->notFound("This ressources don't exist : tontine");
        }

    }
}

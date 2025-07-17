<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\Tontines;

use Yii;

class GetDataByMemberCotisationAction extends \app\modules\v1\base\BaseAction
{
    public function run($tontine,$step,$member,$memberPlace)
    {
        $tontine = Tontines::findOne(['id'=>$tontine]);
        if($tontine!= null and $tontine->is_tontine==1){
           
            return $tontine->membersDetailByStepMemberPlace($step,$member,$memberPlace);
        }else{
            return $this->notFound("This ressources don't exist : tontine");
        }

    }
}

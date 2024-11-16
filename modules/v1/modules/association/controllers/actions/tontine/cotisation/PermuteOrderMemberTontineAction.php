<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\Tontines;

use Yii;

class PermuteOrderMemberTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run($id,$memberId1,$memberPlace1, $memberId2,$memberPlace2)
    {
        $tontine = Tontines::findOne(['id'=>$id]);
        if($tontine!= null and MemberProjet::findOne(['memberId'=>$memberId1,'memberPlace'=>$memberPlace1,'projetId'=>$id,'status'=>1])!=null and MemberProjet::findOne(['memberId'=>$memberId2,,'memberPlace'=>$memberPlace2,'projetId'=>$id,'status'=>1]) != null){
            return MemberProjet::permutationMemberOrder($id,$memberId1,$memberPlace1,$memberId2,$memberPlace2);
        }
        return $this->notFound("This ressources don't exist : id, memberId1, memberId2");
        
    }
}

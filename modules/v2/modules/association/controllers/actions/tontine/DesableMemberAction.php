<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine;

use app\modules\v2\modules\association\models\MemberProjet;
use app\modules\v2\modules\association\models\Tontines;
use Yii;

class DesableMemberAction extends \app\modules\v2\base\BaseAction
{
    public function run($id,$memberId,$memberPlace)
    {
        if ($model=Tontines::findOne(['id'=>$id])){
            
            return MemberProjet::desableMember($memberId,$id,$memberPlace);
            return true ;
        }
        return $this->notFound("This object  not found ");
    }
}

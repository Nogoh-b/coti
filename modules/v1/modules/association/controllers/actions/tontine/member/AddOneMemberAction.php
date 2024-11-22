<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\member;

use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\Tontines;
use Yii;

class AddOneMemberAction extends \app\modules\v1\base\BaseAction
{
    public function run($id,$member)
    {
        $model=Tontines::findOne(['id'=>$id]);
        if ($model != null ){
            if ($model->is_open == 0 ){
                return $this->Unauthorize("Cotisation has start, wait the second step please ! ");
            }
        
            // save item by item 
            MemberProjet::setMember($model,$member);
            return true ;
        }
        return $this->notFound("This object  not found ");
    }
}

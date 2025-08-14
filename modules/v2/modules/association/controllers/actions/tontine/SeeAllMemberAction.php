<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine;

use app\modules\v2\modules\association\models\MemberProjet;
use app\modules\v2\modules\association\models\Tontines;
use Yii;

class SeeAllMemberAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        $model=Tontines::findOne(['id'=>$id]);
        if ($model != null){
            
           return  $model->UpdateSeeAllMember();
        }
        return $this->notFound("This object  not found ");
    }
}

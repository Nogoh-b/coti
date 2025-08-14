<?php

namespace app\modules\v2\modules\business\controllers\actions\location;

use app\modules\v2\modules\business\models\LocationProductSend;
use app\modules\v2\modules\business\models\MemberValidatorProduct;
use Yii;

class DesableMemberAction extends \app\modules\v2\base\BaseAction
{
    public function run($id,$memberId)
    {
        if ($model=LocationProductSend::findOne(['id'=>$id])){
            
            MemberValidatorProduct::desableMember($memberId,$id);
            return true ;
        }
        return $this->notFound("This object  not found ");
    }
}

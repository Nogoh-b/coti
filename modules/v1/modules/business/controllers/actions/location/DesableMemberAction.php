<?php

namespace app\modules\v1\modules\business\controllers\actions\validation;

use app\modules\v1\modules\business\models\LocationProductSend;
use app\modules\v1\modules\business\models\MemberValidatorProduct;
use Yii;

class DesableMemberAction extends \app\modules\v1\base\BaseAction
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

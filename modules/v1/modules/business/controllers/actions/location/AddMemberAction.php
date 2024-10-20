<?php

namespace app\modules\v1\modules\business\controllers\actions\validation;

use app\modules\v1\modules\business\models\LocationProductSend;
use app\modules\v1\modules\business\models\MemberValidatorProduct;
use Yii;

class AddMemberAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model=LocationProductSend::findOne(['id'=>$id]);
        if ($model != null ){
            $datas =$this->stringToArrayRawDataBody();
            // save item by item 
            MemberValidatorProduct::setManyMember($id,$datas);
            return true ;
        }
        return $this->notFound("This object  not found ");
    }
}

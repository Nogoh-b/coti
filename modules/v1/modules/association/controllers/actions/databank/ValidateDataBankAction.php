<?php

namespace app\modules\v1\modules\association\controllers\actions\databank;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;
use app\modules\v1\modules\association\models\DataSendToBankStructure;
use app\modules\v1\modules\association\models\SendToBankStructure;

class ValidateDataBankAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        // validate 
        $data = DataSendToBankStructure::findOne(['structureId'=>$id]);
        if($data != NULL){
            $data->status = 1;
           return  $data->save();
        }

        return  $this->notFound("This item  doesn't exist ". $id );
    }
}

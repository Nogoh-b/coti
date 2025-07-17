<?php

namespace app\modules\v2\modules\association\controllers\actions\databank;

use Yii;
use app\modules\v2\modules\association\models\DataSendToBankStructureProvider;

class ValidateDataBankProviderAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        // validate 
        $data = DataSendToBankStructureProvider::findOne(['id'=>$id]);
        if($data != NULL){
            $data->status = 1;
           return  $data->save();
        }

        return  $this->notFound("This item  doesn't exist ". $id );
    }
}

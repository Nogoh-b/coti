<?php

namespace app\modules\v2\modules\association\controllers\actions\sendtobank;

use Yii;
use app\modules\v2\modules\admin\models\CategoryDocument;
use app\modules\v2\modules\association\models\SendToBankStructure;

class ValidateSendToBankAction extends \app\modules\v2\base\BaseAction
{
    public function run($id,$date_start_recent, $date_end_recent)
    {
        // validate 
        $data = SendToBankStructure::findOne(['id'=>$id]);
        if($data != NULL){
            return $data->validateSendToBank($date_start_recent, $date_end_recent);
        }

        return  $this->notFound("This item  doesn't exist ". $id );
    }
}

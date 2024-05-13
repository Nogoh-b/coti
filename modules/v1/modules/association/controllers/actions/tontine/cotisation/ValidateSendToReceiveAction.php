<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use Yii;
use app\modules\v1\modules\association\models\WantToPayReceiveTontine;

class ValidateSendToReceiveAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        // validate 
        $data = WantToPayReceiveTontine::findOne(['id'=>$id]);
        if($data != NULL){
            return $data->validateSendReceiveTontine();
        }

        return  $this->notFound("This item  doesn't exist ". $id );
    }
}

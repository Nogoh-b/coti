<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\Tontines;
use app\components\DateManager;
use Yii;

class SearchPaymentAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
            if ($model=Tontines::findOne(['id'=>$id])){
                   
            }
        return $this->notFound("This object  not found ");
    }
}

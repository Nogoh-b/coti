<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine;

use app\modules\v2\modules\association\models\Tontines;
use app\components\DateManager;
use Yii;

class SearchPaymentAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
            if ($model=Tontines::findOne(['id'=>$id])){
                   
            }
        return $this->notFound("This object  not found ");
    }
}

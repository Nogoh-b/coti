<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\Tontines;
use Yii;

class setAmountAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        if ($model=Tontines::findOne(['id'=>$id])){
 
            $model->set_amount = $model->set_amount ? Tontines::STATUS_VISIBILITY_NO : Tontines::STATUS_VISIBILITY_YES ;
           return  $model->save(false) ? true : $model->errors;
        } 
    return $this->notFound("This object  not found ");
    }
}

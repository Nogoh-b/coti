<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine;

use app\modules\v2\modules\association\models\Tontines;
use app\components\DateManager;
use Yii;

class UpdateCommissionAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
            if ($model=Tontines::findOne(['id'=>$id])){
                
                if($model->commission == Tontines::STATUS_VISIBILITY_NO ){
                    $model->commission = Tontines::STATUS_VISIBILITY_YES ;
                }else{
                    $model->commission = Tontines::STATUS_VISIBILITY_NO ;
                }
            //    $model->commission = $model->commission ? Tontines::STATUS_VISIBILITY_NO : Tontines::STATUS_VISIBILITY_YES ;
               return  $model->save(false) ? true : $model->errors;
            }
        return $this->notFound("This object  not found ");
    }
}

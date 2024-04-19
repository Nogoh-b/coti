<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\association\models\Tontines;
use app\components\DateManager;
use app\modules\v1\modules\association\models\StepTontine;
use Yii;

class CloseStepAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model=StepTontine::findOne(['id'=>$id]) ;
        if ($model == NULL ){
            return $this->notFound("This object  not found ");
        }
        if ($model->status == 0){
            
            return $this->notFound("This object  closed ! ");
        }
        if ( $model->status == 1){

            $model->status = 0;
            return  $model->save(false);
        }
        return $this->serverError();
    }
}

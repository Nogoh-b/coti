<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\association\models\Tontines;
use app\components\DateManager;
use Yii;

class CloseProjectAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model=Tontines::findOne(['id'=>$id]) ;
        if ($model == NULL ){
            return $this->notFound("This object  not found : ".$id);
        }
        if ($model->linkCodeCash == NULL OR $model->status == Tontines::STATUS_PENDING){
            
            return $this->notFound("This object  not validate if you want to close it ! ");
        }
        if ($model !== NULL and $model->linkCodeCash !== NULL and $model->status == Tontines::STATUS_VALIDATE){

            $model->status = Tontines::STATUS_CLOSE ;
            $model->dateClose = DateManager::dateNowDateTime();
            return  $model->save(false);
        }elseif($model !== NULL and $model->linkCodeCash !== NULL and $model->status == Tontines::STATUS_CLOSE){
            $model->status = Tontines::STATUS_VALIDATE ;
            return  $model->save(false);
        }
        return $this->serverError();
    }
}

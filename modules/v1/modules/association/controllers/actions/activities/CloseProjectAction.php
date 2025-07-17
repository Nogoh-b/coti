<?php

namespace app\modules\v1\modules\association\controllers\actions\activities;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\association\models\Tontines;
use app\components\DateManager;
use app\modules\v1\modules\association\models\ProjetActiviteStructure;
use Yii;

class DesableActivityAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model=ProjetActiviteStructure::findOne(['id'=>$id]) ;
        if ($model == NULL ){
            return $this->notFound("This object  not found ");
        }
        if ($model->status == 0){
            
            return $this->notFound("This object  not validate if you want to close it ! ");
        }
        if ($model->status == 0){
            
            return $this->notFound("This object desable ! ");
        }
        if ( $model->status == Tontines::STATUS_VALIDATE){

            $model->status = 0 ;
            return  $model->save(false);
        }
        return $this->serverError();
    }
}

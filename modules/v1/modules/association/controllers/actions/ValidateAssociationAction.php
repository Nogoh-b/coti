<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\components\DateManager;
use app\modules\v1\modules\association\models\Associations;
use Yii;

class ValidateAssociationAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        /*if(Yii::$app->user->id !=1){
            return $this->forbidden();
        }*/
        
        if ($model=Associations::findOne(['id'=>$id])){
            
            if($model->getCodeCash()){
                $model->status = 1 ;
                $model->dateValidation = DateManager::dateNowDateTime();
            }
            return  $model->save();
        }
        return $this->notFound("This object  not found ");
    }
}

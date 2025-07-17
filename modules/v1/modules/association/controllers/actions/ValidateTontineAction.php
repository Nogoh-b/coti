<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\association\models\Tontines;
use app\components\DateManager;
use Yii;

class ValidateTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        
            if ($model=Tontines::findOne(['id'=>$id])){
                if($model->linkCodeCash == null){
                    return $this->InvalidValue("You can not validate This object : linkCodeCash param is null ");

                }
                $model->status = 1 ;
                $model->dateValidation = DateManager::dateNowDateTime();
               return  $model->save();
            }
        return $this->notFound("This object  not found ");
    }
}

<?php

namespace app\modules\v1\modules\association\controllers\actions\activities;

use app\components\DateManager;
use app\modules\v1\modules\association\models\ProjetActiviteStructure;


class ValidateActivityAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        
            if ($model=ProjetActiviteStructure::findOne(['id'=>$id])){
                $model->status = 1 ;
                $model->dateValidation = DateManager::dateNowDateTime();
               return  $model->save();
            }
        return $this->notFound("This object  not found ");
    }
}

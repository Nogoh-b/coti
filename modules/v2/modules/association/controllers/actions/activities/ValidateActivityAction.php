<?php

namespace app\modules\v2\modules\association\controllers\actions\activities;

use app\components\DateManager;
use app\modules\v2\modules\association\models\ProjetActiviteStructure;


class ValidateActivityAction extends \app\modules\v2\base\BaseAction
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

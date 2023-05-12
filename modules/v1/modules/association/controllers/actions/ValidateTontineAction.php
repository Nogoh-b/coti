<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\association\models\Tontines;
use Yii;

class ValidateTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        
            if ($model=Tontines::findOne(['id'=>$id])){
               return  $model->save();
            }
        return $this->notFound("This object  not found ");
    }
}

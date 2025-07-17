<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine;

use app\modules\v2\modules\association\models\AssociationMembers;
use app\modules\v2\modules\association\models\Tontines;
use app\components\DateManager;
use Yii;

class UpdateVisibilityAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
            if ($model=Tontines::findOne(['id'=>$id])){
 
                $model->visibility = $model->visibility ? Tontines::STATUS_VISIBILITY_NO : Tontines::STATUS_VISIBILITY_YES ;
               return  $model->save(false) ? true : $model->errors;
            }
        return $this->notFound("This object  not found ");
    }
}

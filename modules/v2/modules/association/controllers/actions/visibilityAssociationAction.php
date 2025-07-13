<?php

namespace app\modules\v2\modules\association\controllers\actions;

use app\modules\v2\modules\association\models\AssociationMembers;
use app\components\DateManager;
use app\modules\v2\modules\association\models\Associations;
use Yii;

class visibilityAssociationAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        
        if ($model=Associations::findOne(['id'=>Yii::$app->user->id])){
            
            $model->visibility = $model->visibility = 1 ? 0 : 1 ;
            return  $model->save(false);
        }
        return $this->notFound("This object  not found ". Yii::$app->user->id);
    }
}

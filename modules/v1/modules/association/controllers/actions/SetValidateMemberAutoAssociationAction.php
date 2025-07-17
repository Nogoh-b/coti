<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\components\DateManager;
use app\modules\v1\modules\association\models\Associations;
use Yii;

class SetValidateMemberAutoAssociationAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        
        if ($model=Associations::findOne(['id'=>Yii::$app->user->id])){
            if($model->validateMember == 1){
				 $model->validateMember = 0 ;
			}else{
				 $model->validateMember = 1 ;
			}
            return  $model->save(false);
        }
        return $this->notFound("This object  not found ". Yii::$app->user->id);
    }
}

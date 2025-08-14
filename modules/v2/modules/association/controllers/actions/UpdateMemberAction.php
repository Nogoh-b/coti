<?php

namespace app\modules\v2\modules\association\controllers\actions;

use app\modules\v2\modules\association\models\AssociationMembers;
use Yii;

class UpdateMemberAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        $memberId = Yii::$app->request->getBodyParam('memberId');
        $associationId = Yii::$app->user->id;
            if ($model=AssociationMembers::getModel($memberId,$associationId)){
               return  $model->save(false);
            }
        return $this->notFound("This combinaison not found ");
    }
}

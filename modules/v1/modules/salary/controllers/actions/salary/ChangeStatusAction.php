<?php

namespace app\modules\v1\modules\salary\controllers\actions\salary;

use app\components\StringManager;
use app\modules\v2\modules\association\models\AssociationMembers;
use app\modules\v2\modules\loans\models\Commission;
use Yii;
use app\modules\v1\modules\salary\models\SalaryMember;

class ChangeStatusAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        // validate 
        $dto =  Yii::$app->getRequest()->getBodyParams();
        $model = SalaryMember::findOne($id);
        $model->status = $dto['status'];
        // return $model;
        // $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        // $model->structureId = Yii::$app->user->id;
        
        if ($model->validate() and $model->save())
        {
            return $model;
        }
       return  $model->errors;
    }
}

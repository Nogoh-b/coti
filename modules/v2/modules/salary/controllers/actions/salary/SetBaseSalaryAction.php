<?php

namespace app\modules\v2\modules\salary\controllers\actions\salary;

use app\components\StringManager;
use app\modules\v2\modules\salary\models\SalaryMember;
use Yii;
class SetBaseSalaryAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        // validate 
        $dto =  Yii::$app->getRequest()->getBodyParams();
        $model = SalaryMember::findOne(['memberId' => $dto['memberId'], 'structureId' => $dto['structureId']]);
        $model->salary = $dto['salary'];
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

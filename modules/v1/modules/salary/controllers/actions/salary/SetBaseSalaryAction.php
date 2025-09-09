<?php

namespace app\modules\v1\modules\salary\controllers\actions\salary;
use yii\web\NotFoundHttpException;
use app\components\StringManager;
use app\modules\v1\modules\salary\models\SalaryMember;
use Yii;
class SetBaseSalaryAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        // validate 
        $dto =  Yii::$app->getRequest()->getBodyParams();
        $model = SalaryMember::findOne(['memberId' => $dto['memberId'], 'structureId' => $dto['structureId'], 'status' => 1]);
        if (!$model) {
            throw new NotFoundHttpException("SalaryMember not found");
        }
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

<?php

namespace app\modules\v1\modules\salary\controllers\actions\salary;

use app\components\StringManager;
use app\modules\v1\modules\salary\models\SalaryMember;
use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v1\modules\association\models\AssociationMembers;

class SetBaseSalaryAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        // validate 
        $dto =  Yii::$app->getRequest()->getBodyParams();
        $isCreate =  Yii::$app->getRequest()->getQueryParams();
        if($isCreate){
            if(AssociationMembers::getModel( $dto['memberId'],Yii::$app->user->id) == null){
                return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Member does not member in this structure!');
            }
            $modelExist = SalaryMember::findOne(['memberId' => $dto['memberId'], 'structureId' => Yii::$app->user->id, 'status' => 1]);
            if($modelExist)
                throw new NotFoundHttpException('Salarié deja existant dans cette structure');

            $model = new SalaryMember();
            $model->load(Yii::$app->getRequest()->getBodyParams(), '');
            $model->structureId = Yii::$app->user->id;
            
            if ($model->validate() and $model->save())
            {
                return $model;
            }
        }else{
            $model = SalaryMember::findOne(['memberId' => $dto['memberId'], 'structureId' => Yii::$app->user->id, 'status' => 1]);
            $model->salary = $dto['salary'];
            if ($model->validate() and $model->save())
            {
                return $model;
            }

        }
       return  $model->errors;
    }
}

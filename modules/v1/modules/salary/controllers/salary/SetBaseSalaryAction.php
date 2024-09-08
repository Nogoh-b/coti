<?php

namespace app\modules\v1\modules\loans\controllers\actions\loans;

use app\components\StringManager;
use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\salary\models\SalaryMember;
use Yii;
class SetBaseSalaryAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        // validate 
        $model = new SalaryMember();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        $model->structureId = Yii::$app->user->id;
        
        if ($model->validate() and $model->save())
        {
            return $model;
        }
       return  $model->errors;
    }
}

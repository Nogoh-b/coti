<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\components\DateManager;
use app\modules\v1\modules\association\models\MemberProjet;
use Yii;

class ValidateClauseAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model=MemberProjet::findOne(['projetId'=>$id,'memberId'=>Yii::$app->user->id]) ;
        if ($model == NULL ){
            return $this->notFound("This object  not found ");
        }
        if ($model->status == 0 OR $model->clause == 1){
            
            return $this->Unauthorize(" You don't have access for this Action ! ");
        }
        $model->clause = 1;
        $model->dateValidateClause =  DateManager::dateNowDateTime();
        return  $model->save(false);
    }
}

<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\components\DateManager;
use app\modules\v1\modules\association\models\MemberProjet;
use Yii;

class ValidateClauseAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $models = MemberProjet::find(['projetId'=>$id,'memberId'=>Yii::$app->user->id,'status'=>1])->all() ;
        if ($models == NULL ){
            return $this->notFound("This object  not found ");
        }
        foreach($models as $value){
            if ($value->clause == 0){
                $value->clause = 1;
                $value->dateValidateClause =  DateManager::dateNowDateTime();
                $value->save(false);

            }
        }
    }
}

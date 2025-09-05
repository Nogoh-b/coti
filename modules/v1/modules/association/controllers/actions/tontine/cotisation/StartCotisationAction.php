<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\Tontines;
use app\components\DateManager;
use Yii;
use app\modules\v1\modules\association\models\TontineAutoPay;
use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\MemberProjet;
class StartCotisationAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model=Tontines::findOne(['id'=>$id]) ;
        if ($model == NULL ){
            return $this->notFound("This object  not found ");
        }

        $isOpen = $model->is_open;

        $countMember = $model->getMemberProjets()->count();
        if($countMember > 0){
            $model->totalTarget =  $model->totalAmount * $countMember ;
            $model->is_open = 0 ;
            if($model->save(false)){
                if($isOpen == 1)
                    return PayerTontine::autoBuyTontine($model);
                return true ;
            }

        }else{
            return $this->notFound("This cotisation  don't have member : if you want to start it add member");
        }
    }
}

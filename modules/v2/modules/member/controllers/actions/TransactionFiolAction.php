<?php

namespace app\modules\v2\modules\member\controllers\actions;

use app\modules\v2\modules\association\models\PayerTontine;
use app\modules\v2\modules\member\models\Parrainage;

use Yii;
use Curl\Curl;
class TransactionFiolAction extends \app\modules\v2\base\BaseAction
{
    public function run($id,$fiol)
    {
        if(!Parrainage::ifFiol(Yii::$app->user->id,$fiol)){
            $this->forbidden("You are not allow to perform this action : it is not your fiol ");
        }
        $datas= PayerTontine::find()->where(['memberId'=>$fiol,'tontineId'=>$id ,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS]) ;
        return $this->PrepareDataProvider($datas);
    }
}

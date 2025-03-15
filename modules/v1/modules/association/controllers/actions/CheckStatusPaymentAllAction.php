<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\Tontines;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class CheckStatusPaymentAllAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        if(ISSET($_GET['id'])){
            $modelPayments= PayerTontine::find()->where(['status'=>PayerTontine::PAYMENT_STATUS_PENDING,'tontineId'=>$_GET['id']])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_ERROR,'tontineId'=>$_GET['id']])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_INIT,'tontineId'=>$_GET['id']])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_CORRUPTED,'tontineId'=>$_GET['id']])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_INITIATED,'tontineId'=>$_GET['id']])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_PROCESSING,'tontineId'=>$_GET['id']])
            ->all();
            //$modelPayments =  PayerTontine::find()->where(['status'=>PayerTontine::PAYMENT_STATUS_PENDING,'tontineId'=>$_GET['id']])->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_CORRUPTED,'tontineId'=>$_GET['id']])->all();
        }else{
            $modelPayments= PayerTontine::find()->where(['status'=>PayerTontine::PAYMENT_STATUS_PENDING])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_ERROR])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_INIT])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_CORRUPTED])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_INITIATED])
            ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_PROCESSING])
            ->all();
            //$modelPayments =  PayerTontine::find()->where(['status'=>PayerTontine::PAYMENT_STATUS_PENDING])->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_CORRUPTED])->all();
        }
         if($modelPayments == null){
             return $this->notFound("Payment pendding doesn't exist");
         }
         foreach ($modelPayments as $value):
              $value->checkStatusPayment($value->token);
         endforeach;

         return true;
        
    }
}

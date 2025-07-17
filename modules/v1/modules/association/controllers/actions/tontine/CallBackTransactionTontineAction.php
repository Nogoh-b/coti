<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\PayerReceiveTontine; 
use app\modules\v1\modules\association\models\PayerTontine; 
use Yii;
class CallBackTransactionTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        if(\Yii::$app->request->isPost){
            $paymentCode = \Yii::$app->request->post('data')['id'];
            $type = \Yii::$app->request->post('data')['type'];
            if($type =='DISBURSEMENT'){
                $modelPayment =  PayerReceiveTontine::findOne(['paymentCode'=>$paymentCode]);
                $modelPayment->status = \Yii::$app->request->post('data')['paymentStatus'];

            }elseif($type =='COLLECTION'){
                $modelPayment =  PayerTontine::findOne(['paymentCode'=>$paymentCode]);
                $modelPayment->status = \Yii::$app->request->post('data')['paymentStatus'];
            }
    
           return $modelPayment->save();

        }

        return $this->Unauthorize('You must send this action in POST Method !');
    }
}

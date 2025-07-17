<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\WantToPayReceiveTontine;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class PayerTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run($externPay=false)
    {
          
        $model = new PayerTontine(['scenario'=>PayerTontine::SCENARIO_BUY_TONTINE]);
        $model->attributes =  \Yii::$app->request->post();
        if($model->validate()){
			    
            if(WantToPayReceiveTontine::findOne(['tontineId'=>$model->tontineId, 'status'=>0])!= null){
                return $this->Unauthorize("This tontine have pending payment, please wait a few minutes to try again !");
            }
            if($model->tontine->is_tontine == 1 && MemberProjet::getNextMember($model->tontineId)== null){
                return $this->Unauthorize("This tontine not have members about the next round : Config the new step or members please !");
            }
            
            if($model->tontineId == 52 && $model->amount<5000){
                return $this->Unauthorize("Amount must be more than 5000 fcfa!");
            }
            /*if($model->tontineId == PayerTontine::MENDO_FINANCE_PROJECT && $model->provider==PayerTontine::PROVIDER_OM){
                return $this->Unauthorize("Provider must be only MOMO for this project !");
            }*/
            /*if($model->provider==PayerTontine::PROVIDER_OM){
                return $this->Unauthorize("Provider must be only MOMO now !");
            }*/
            if($model->tontineId == 52 && $model->amount<5000){
                return $this->Unauthorize("Amount must be more than 5000 fcfa!");
            }
            // verify if is member in current Project/tontine before make payment else send unAuthorize exception
            return $model->buyTontine(false,$externPay);
        } 
        return $model->errors;
    }
}

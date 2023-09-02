<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;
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
            // verify if is member in current Project/tontine before make payment else send unAuthorize exception
            return $model->buyTontine(false,$externPay);
        } 
        return $model->errors;
    }
}

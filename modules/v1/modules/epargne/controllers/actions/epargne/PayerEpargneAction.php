<?php

namespace app\modules\v1\modules\epargne\controllers\actions\epargne;

use app\modules\v1\modules\epargne\models\PayerEpargne;
use app\modules\v1\modules\epargne\models\EpargneMember;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class PayerEpargneAction extends \app\modules\v1\base\BaseAction
{
    public function run($externPay=false)
    {
          
        $model = new PayerEpargne(['scenario'=>PayerEpargne::SCENARIO_BUY_EPARGNE]);
        $model->attributes =  \Yii::$app->request->post();

        if($model->validate()){
            if(EpargneMember::isValide()){
                return $model->buyEpargne();
            }
            else{
                return $this->Unauthorize("Unauthorize this action : Your account desabled");
            }
        } 
        return $model->errors;
    }
}

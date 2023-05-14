<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\Tontines;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class PayerTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        
        $model = new PayerTontine(['scenario'=>PayerTontine::SCENARIO_BUY_TONTINE]);
        $model->attributes =  \Yii::$app->request->post();

        if($model->validate()){
            return $model->buyTontine();
        } 
        return $model->errors;
    }
}

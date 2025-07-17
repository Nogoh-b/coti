<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\member\models\Parrainage;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class PayerTontineFiolAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        
        
        if(!Parrainage::ifFiol(Yii::$app->user->id,$id)){
            $this->forbidden("You are not allow to perform this action : it is not your fiol ");
        }
        $model = new PayerTontine(['scenario'=>PayerTontine::SCENARIO_BUY_TONTINE]);
        $model->attributes =  \Yii::$app->request->post();

        if($model->validate()){
            return $model->buyTontine($id);
        } 
        return $model->errors;
    }
}

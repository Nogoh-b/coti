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
        $urlCashPayer = Yii::getAlias('@payementOM');
       $curl = new curl\Curl;
        $params = [
            'subscriberMsisdn' => '696390481',
            'amount' => '1'
        ];
        
       return $curl->setRequestBody(json_encode($params))->setHeaders([
            
            'Content-Type' => 'application/json',
            //'Content-Length' => strlen(json_encode($params)),
            "Accept: application/json"
            ])->post($urlCashPayer.'/5c455759-8daf-48d1-8202-4793a9a6826a');
    
       // $curl = new Curl();
       // $curl->setHeader('Content-Type', 'application/json');
        //$curl->setHeader('Accept', '*/*'); 
       /* $curl->post($urlCashPayer.'/5c455759-8daf-48d1-8202-4793a9a6826a', [
            'subscriberMsisdn' => '698499480',
            'amount' => '1'
        ]);
        return  $curl->response; 
       
        $model = new PayerTontine(['scenario'=>PayerTontine::SCENARIO_BUY_TONTINE]);
        $model->attributes =  \Yii::$app->request->post();

        if($model->validate()){
            return $model->buyTontine();
        } */
        return $model->errors;
    }
}

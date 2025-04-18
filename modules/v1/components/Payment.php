<?php


namespace app\modules\v1\components;

use app\models\ContactForm;
use Yii;
use linslin\yii2\curl;

/**
 * Make all methods for all actions the file manage mail 
 *
 * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
 * @version V1.0.0
 * @copyright (c) 2024,  Ngbwa Hugues
 */
class Payment {
    

    const PROVIDER_OM = "OM";
    const PROVIDER_MOMO = "MOMO";

    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_EXPIRED = "EXPIRED";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";


   static function getTokenDisbursement()
    {

        $curl = new curl\Curl();
        $params = [
            'customerKey' => Yii::getAlias('@customerKeyDisbursement'),
            'customerSecret' => Yii::getAlias('@customerSecretDisbursement'),
        ];

        //$tontineModel = Tontines::findById($model->tontineId);
        $data = $curl->setRequestBody(json_encode($params))->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
        ])->post(Yii::getAlias('@getTokenCashDisbursment'));

        return  json_decode($data, true);
          
    }
    public static function checkStatusPayment($codePaymenCash,$model)
    {

        $urlCashPayerStatus = Yii::getAlias('@checkStatutWithdrawal');
       
        //get Token Disbursement
        $dataToken = self::getTokenDisbursement();
        // $urlCashPayer = Yii::getAlias('@checkStatutpayment');
        $curl = new curl\Curl();
        $data = $curl->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
            'Authorization'=> 'Bearer '.$dataToken['access_token']
        ])->get($urlCashPayerStatus . '/' . $codePaymenCash);
        //return $urlCashPayer.'/'.$codePaymenCash;
        $requestStatusPayment = json_decode($data, true);
        //return $requestStatusPayment['data']['paymentStatus'];
        if($requestStatusPayment !=null ){
            if ($requestStatusPayment['data']['paymentStatus'] == self::PAYMENT_STATUS_SUCCESS) {
                // the payment is done
                 self::updateStatus($model);
                 return $model->status;
            } else {
                $model->status = $requestStatusPayment['data']['paymentStatus'];
                return $model->save() ? $model->status : $model->errors;
            }
        }
        return $model->errors;
    }
    static function  updateStatus($model)
    {

       
        if($model->status != self::PAYMENT_STATUS_SUCCESS){
            $model->status = self::PAYMENT_STATUS_SUCCESS;
            
            return $model->save();
        }
        return true ; 
        
    }
}

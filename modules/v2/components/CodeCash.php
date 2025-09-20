<?php


namespace app\modules\v2\components;

use app\models\ContactForm;
use Yii;
use linslin\yii2\curl;
use app\components\DateManager;

/**
 * Make all methods for all actions the file manage mail 
 *
 * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
 * @version V1.0.0
 * @copyright (c) 2024,  Ngbwa Hugues
 */
class CodeCash {
    

    const PROVIDER_OM = "OM";
    const PROVIDER_MOMO = "MOMO";

    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_EXPIRED = "EXPIRED";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";


   public static function getCodeCash( $name, $description, $totalTarget, $id  )
    {     
        
        $curl = new curl\Curl();
        $params = [
            'name' =>Yii::getAlias('@mendoFinanceCodeCash') . '-'. $name,
            'description' => $description,
            'amount' => $totalTarget,
            'applyCommissionClient' => true,
			'notifUrl'=> "https://coti.mendo.cm"
        ];
        $data = $curl->setRequestBody(json_encode($params))->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
            'x-auth-key'=> Yii::getAlias('@customerKeyDisbursement')
        ])->post(Yii::getAlias('@createServiceByKey').'/'. $id);
            
        $requestPayment = json_decode($data, true);
        if(isset($requestPayment['data']['id'])){
            return $requestPayment['data']['id'] ;
        }else{
            // file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileCreateCashCode.txt", json_encode($requestPayment,JSON_PRETTY_PRINT).','.DateManager::dateNowDateTime().'" =>cash",',FILE_APPEND); 

            return false ;
        } 
    }
}

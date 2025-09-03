<?php


namespace app\modules\v2\components;

use Yii;
use linslin\yii2\curl;
use app\components\StringManager;
use app\components\DateManager;
use app\modules\v2\modules\account\models\ContactForm;
use yii\web\ServerErrorHttpException;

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
    const MAX_AMOUNT = 300000;

    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_EXPIRED = "EXPIRED";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";
    const MENDO_FINANCE_PROJECT = 234;
    const GRILLE_PRICE_EPARGNE = [
        '0'=>[
            'min'=>100,
            'max'=>500,
            'price'=>20,
            'percent'=>null
        ],
        '1'=>[
            'min'=>501,
            'max'=>2000,
            'price'=>40,
            'percent'=>null
        ],
        '2'=>[
            'min'=>2001,
            'max'=>40000,
            'price'=>null,
            'percent'=>0.021
        ],
        '3'=>[
            'min'=>40001,
            'price'=>null,
            'percent'=>0.0187
        ],

    ];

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
        $data_ = json_decode($data, true);
        //

        return  $data_;
          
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
    
    static function  calculCommission1($type,$provider)
    {
        $commission = 0;
        // return $type . '=='. Payment::MENDO_FINANCE_PROJECT .' AND '. $provider .'=='. Payment::PROVIDER_OM;
        if($type == Payment::MENDO_FINANCE_PROJECT AND $provider == Payment::PROVIDER_OM){
            $commission = 0.020;
        }elseif($type == Payment::MENDO_FINANCE_PROJECT AND $provider == Payment::PROVIDER_MOMO){
            $commission =  0.020;
            // return round($commission, 0);
        } 
        return $commission;
        
    }

    static function  calculCommission($type,$amount,$provider)
    {
        $commission = 0;
        
        if($type == Payment::MENDO_FINANCE_PROJECT && ($provider == Payment::PROVIDER_OM || $provider == Payment::PROVIDER_MOMO)) {
            foreach (self::GRILLE_PRICE_EPARGNE as $tranche) {
                // Vérifier si le montant est dans la tranche courante
                if ((isset($tranche['min']) && $amount >= $tranche['min']) &&
                    (!isset($tranche['max']) || $amount <= $tranche['max'])) {
                    
                    // Calcul selon prix fixe ou pourcentage
                    if ($tranche['price'] !== null) {
                        $commission = $tranche['price'];
                    } else {
                        $commission = $amount * $tranche['percent'];
                    }
                    break; // On sort de la boucle dès qu'on trouve la tranche
                }
            }
        }
        
        return round($commission,0);
            
    }

    static function buy($data) {
        // 1. Détermination de l'URL du provider
        if ($data->provider == self::PROVIDER_OM) {
            $urlCashPayer = Yii::getAlias('@payementOM');
        } elseif ($data->provider == self::PROVIDER_MOMO) {
            $urlCashPayer = Yii::getAlias('@payementMOMO');
        } else {
            return [
                'error' => 'Provider non supporté',
                'valid_providers' => [self::PROVIDER_OM, self::PROVIDER_MOMO]
            ];
        }
        // return Payment::calculCommission($data->type, $data->provider);
        // 2. Préparation des données
        $token = $data->token;
        $commission = Payment::calculCommission($data->type,  $data->amount, $data->provider) ;
        // $amount = $data->amount + Payment::calculCommission($data->type, $data->provider) * $data->amount;
        $amount = $data->amount +  $commission;
        
        $params = [
            'subscriberMsisdn' => (string)$data->number,
            'amount' => (string)round($amount, 0),
            'callBackUrl' => Yii::getAlias('@callBackTransaction'),
            'externalId' => $token
        ];

        $fullUrl = $urlCashPayer . '/' . $data->linkCodeCash;
        $payload = json_encode($params);

        // 3. Exécution de la requête
        $curl = new curl\Curl();
        $response = $curl->setRequestBody($payload)
                    ->setHeaders([
                        'Accept: */*',
                        'Content-Type' => 'application/json',
                    ])
                    ->post($fullUrl);

        $requestPayment = json_decode($response, true);
        /*if (isset($requestPayment['statusCode']) && $requestPayment['statusCode'] >= 400) {
            throw new \Exception(
                $requestPayment['message'] ?? 'Une erreur est survenue',
                $requestPayment['statusCode']
            );
        }*/
        
        // 4. Formatage des données de débogage
        $debugInfo = [
            'request_url' => $fullUrl,
            'request_payload' => $params,
            'raw_response' => $response,
            'decoded_response' => $requestPayment,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // 5. Gestion des erreurs (avec enregistrement en fichier)
        if (!isset($requestPayment['data']['payToken'])) {
            return $debugInfo;
            file_put_contents(
                Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileBuyFromProvider.txt", 
                json_encode($debugInfo, JSON_PRETTY_PRINT).PHP_EOL, 
                FILE_APPEND
            );
            
            // Retourne les infos de débogage + message d'erreur
            $debugInfo['error_message'] = 'Erreur ou Montant insuffisant';
            return $response;
        }
        return $response;
        // 6. Retourne les infos complètes pour le débogage
        return $debugInfo;
    } 

    


        /**
    * Effectue un retrait vers un compte mobile money
    * 
    * @param object $data Les données de la transaction
    * @return array Réponse de l'API ou informations de débogage en cas d'erreur
    */
    public static function withdrawal($data) {
        // 1. Vérification du provider supporté
        if (!in_array($data->provider, [self::PROVIDER_OM, self::PROVIDER_MOMO])) {
            return [
                'error' => 'Provider non supporté',
                'valid_providers' => [self::PROVIDER_OM, self::PROVIDER_MOMO]
            ];
        }
        // $token = (string)StringManager::setToken();
        $token = $data->token;

        // 2. Préparation des données
        $params = [
            'recieverName' => (string)$data->nameReceive,
            'phoneNumber' => (string)$data->bankNumber,
            'amount' => (string)$data->amount,
            'provider' => (string)$data->provider,
            'externalId' => (string)$token,
            'urlNotify' => Yii::getAlias('@callBackTransaction')
        ];

        // 3. Récupération du token d'authentification
        $dataToken = self::getTokenDisbursement(); 
        
        // 4. Exécution de la requête
        $curl = new curl\Curl();
        $response = $curl->setRequestBody(json_encode($params))
                    ->setHeaders([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer '.$dataToken['access_token']
                    ])
                    ->post(Yii::getAlias('@WithdrawalUrl'));

        $requestPayment = json_decode($response, true);

        // 5. Formatage des données de débogage
        $debugInfo = [
            'request_url' => Yii::getAlias('@WithdrawalUrl'),
            'request_payload' => $params,
            'raw_response' => $response,
            'decoded_response' => $requestPayment,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // 6. Gestion des erreurs
        if (!isset($requestPayment['data']['payToken'])) {
            file_put_contents(
                Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileWithdrawal.txt",
                json_encode($debugInfo, JSON_PRETTY_PRINT).PHP_EOL,
                FILE_APPEND
            );
            
            $debugInfo['error_message'] = 'Erreur lors du retrait';
            return $requestPayment;
        }
        return $requestPayment;
        // 7. Retourne les données de la transaction
        return [
            'success' => true,
            'transaction' => $requestPayment['data'],
            'debug_info' => $debugInfo,
            'request_payload' => $params
        ];
    }

    public static function sendEmail($pinAccess)
    {
        $data = [
            'name'=>'Mmeber',
            'pin'=>$pinAccess
        ];
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'login-pin';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = 'mail@mendofinances.cv';
        $model->subject = Yii::t('app', 'Want to login in to {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        // $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport_1());
        
        return $model->sendOtp();
        // return $model->contactUsers1(['email' => 'nogohbrice@gmail.com'], $viewName,[],$data);
    }



}

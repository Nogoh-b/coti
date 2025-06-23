<?php


namespace app\modules\v1\components;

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


    public static function getCodeCash($name, $description, $totalTarget, $associationId)
    {
        // 1) Construire l'URL et le payload
        $url     = Yii::getAlias('@createServiceByKey') . '/' . $associationId;
        $method  = 'POST';
        $payload = [
            'name'                  => $name,
            'description'           => $description,
            'amount'                => $totalTarget,
            'applyCommissionClient' => true,
            'notifUrl'              => "https://coti.mendo.cm",
        ];

        // 2) Envoyer la requête
        $curl = new curl\Curl();
        $rawResponse = $curl
            ->setRequestBody(json_encode($payload))
            ->setHeaders([
                'Accept: */*',
                'Content-Type: application/json',
                'x-auth-key' => Yii::getAlias('@customerKeyDisbursement'),
            ])
            ->post($url);

        // 3) Décoder la réponse
        $response = json_decode($rawResponse, true);

        // 4) Si vous souhaitez toujours retourner l'ID en plus du debug
        $id = $response['data']['id'] ?? null;

        // 5) Retourner toutes les infos
        return [
            'url'      => $url,
            'method'   => $method,
            'payload'  => $payload,
            'response' => $response,
            'id'       => $id,
        ];
    }

}

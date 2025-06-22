<?php

namespace app\modules\v1\base;

use yii\httpclient\Client;
use yii\httpclient\Request;
use yii\web\ServerErrorHttpException;
use yii\web\UploadedFile;
use Yii;

/**
 * Trait CoreApiHelper
 * Helper for making Core Banking API calls with JSON, URL-encoded or multipart/form-data.
 */
trait CoreApiHelper
{
    /**
     * Perform a Core Banking API request.
     *
     * @param string $method    HTTP method (GET, POST, PUT, PATCH, DELETE)
     * @param string $url       Relative endpoint (e.g. 'kyc/documents')
     * @param array  $params    Query/body parameters
     * @param bool   $multipart If true, sends as multipart/form-data; otherwise uses JSON or URL-encoded
     * @param string $format    Client::FORMAT_JSON or Client::FORMAT_URLENCODED
     * @return mixed            Decoded JSON response
     * @throws ServerErrorHttpException on HTTP error
     */
    protected function callCore(
        string $method,
        string $url,
        array $params = [],
        bool $multipart = false,
        string $format = Client::FORMAT_JSON
    ) {
        // Configure HTTP client with base URL and default headers
        $client = new Client([
            'baseUrl'        => Yii::$app->params['coreApiBaseUrl'],
            'requestConfig'  => [
                'headers' => [
                    'Authorization' => 'Bearer ' . Yii::$app->params['coreApiToken'],
                ],
            ],
            'responseConfig' => ['format' => Client::FORMAT_JSON],
        ]);

        // Build request
        /** @var Request $request */
        $request = $client->createRequest()
            ->setMethod(strtoupper($method))
            ->setUrl($url);

        if ($multipart) {
    // Prépare un tableau où les UploadedFile deviennent des CURLFile
    $payload = [];
    foreach ($params as $key => $value) {
        if ($value instanceof \yii\web\UploadedFile) {
            // construit un CURLFile avec le chemin, le mimeType et le nom
            return $value;
            $payload[$key] = new \CURLFile(
                $value->tempName,
                $value->type,
                $value->name
            );
        } else {
            $payload[$key] = $value;
        }
    }
    // Yii2-HTTPClient détectera l'objet CURLFile et passera en multipart/form-data
    $request->setData($payload);
} else {
    // JSON ou URL-ENCODED comme avant
    $request->setFormat($format)
            ->setData($params);
}


        try {
            $response = $request->send();
        } catch (\Exception $e) {
            throw new ServerErrorHttpException('Erreur Core API : ' . $e->getMessage());
        }

        if (!$response->isOk) {
            throw new ServerErrorHttpException(
                'Core API error ' . $response->statusCode . ': ' . json_encode($response->data)
            );
        }

        return $response->data;
    }
}

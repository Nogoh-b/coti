<?php

namespace app\modules\v2\base;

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
    array $queryParams = [],
    bool $multipart = false,
    string $format = Client::FORMAT_JSON,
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

    // Parse URL to handle existing query parameters
    $parsedUrl = parse_url($url);
    $path = $parsedUrl['path'] ?? $url;
    $existingQuery = [];

    if (isset($parsedUrl['query'])) {
        parse_str($parsedUrl['query'], $existingQuery);
    }

    // Merge existing query params with new ones
    $mergedQueryParams = array_merge($existingQuery, $queryParams);

    // Build request
    /** @var Request $request */
    $request = $client->createRequest()
        ->setMethod(strtoupper($method))
        ->setUrl($path);

    // Add query parameters if any
    if (!empty($mergedQueryParams)) {
        $request->setUrl($path . '?' . http_build_query($mergedQueryParams));
    }

    // Handle request body
    if (in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'])) {
        if ($multipart) {
            $payload = [];
            foreach ($params as $key => $value) {
                if ($value instanceof \yii\web\UploadedFile) {
                    $payload[$key] = new \CURLFile(
                        $value->tempName,
                        $value->type,
                        $value->name
                    );
                } else {
                    $payload[$key] = $value;
                }
            }
            $request->setData($payload);
        } else {
            $request->setFormat($format)
                   ->setData($params);
        }
    } else {
        // For GET, DELETE, etc. add params to query if not already in URL
        if (!empty($params) ){
            $queryString = http_build_query($params);
            $currentUrl = $request->getUrl();
            $request->setUrl($currentUrl . (strpos($currentUrl, '?') === false ? '?' : '&') . $queryString);
        }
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


    protected function callCoreMultipartCurl(
        string $method,
        string $url,
        array $dtoParams,
        string $fileField = 'file'
    ) 
    {
        // Retrieve UploadedFile
        /** @var UploadedFile $file */
        $file = UploadedFile::getInstanceByName($fileField);
        if (!$file) {
            throw new ServerErrorHttpException("Fichier '$fileField' manquant.");
        }

        // Build POST fields with CURLFile
        $postFields = [];
        foreach ($dtoParams as $k => $v) {
            $postFields[$k] = $v;
        }
        $postFields[$fileField] = new \CURLFile(
            $file->tempName,
            $file->type,
            $file->name
        );

        // Full URL
        $fullUrl = rtrim(Yii::$app->params['coreApiBaseUrl'], '/') . '/' . ltrim($url, '/');

        // Initialize cURL
        $ch = curl_init($fullUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . Yii::$app->params['coreApiToken'],
            // cURL sets Content-Type for multipart
        ]);

        $resp = curl_exec($ch);
        if ($resp === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new ServerErrorHttpException('Curl error: ' . $err);
        }
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code < 200 || $code >= 300) {
            throw new ServerErrorHttpException("Core API a répondu $code : $resp");
        }

        $data = json_decode($resp, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ServerErrorHttpException('JSON decode error: ' . json_last_error_msg());
        }

        return $data;
    }

    protected function callCoreMultipartCurlV1(
        string $method,
        string $url,
        array $dtoParams,
        string $fileField = 'file',
        $fileSource = null // string path | \CURLFile | ['path'=>..., 'name'=>..., 'type'=>...]
    ) {
        // 1) Résoudre la source du fichier
        if ($fileSource instanceof \CURLFile) {
            $curlFile = $fileSource;
        } elseif (is_string($fileSource) && is_file($fileSource)) {
            $curlFile = new \CURLFile($fileSource, mime_content_type($fileSource) ?: 'application/octet-stream', basename($fileSource));
        } elseif (is_array($fileSource) && !empty($fileSource['path']) && is_file($fileSource['path'])) {
            $curlFile = new \CURLFile($fileSource['path'], $fileSource['type'] ?? 'application/octet-stream', $fileSource['name'] ?? basename($fileSource['path']));
        } else {
            // fallback: essayer l’upload de la requête
            /** @var \yii\web\UploadedFile|null $file */
            $file = \yii\web\UploadedFile::getInstanceByName($fileField);
            if (!$file) {
                throw new \yii\web\ServerErrorHttpException("Fichier '$fileField' manquant.");
            }
            $curlFile = new \CURLFile($file->tempName, $file->type, $file->name);
        }

        // 2) Champs post
        $postFields = $dtoParams;
        $postFields[$fileField] = $curlFile;

        // 3) cURL
        $fullUrl = rtrim(\Yii::$app->params['coreApiBaseUrl'], '/') . '/' . ltrim($url, '/');
        $ch = curl_init($fullUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method),
            CURLOPT_POSTFIELDS     => $postFields,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . \Yii::$app->params['coreApiToken']],
            CURLOPT_TIMEOUT        => 60,
        ]);

        $resp = curl_exec($ch);
        if ($resp === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new \yii\web\ServerErrorHttpException('Curl error: ' . $err);
        }
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code < 200 || $code >= 300) {
            throw new \yii\web\ServerErrorHttpException("Core API a répondu $code : $resp");
        }

        $data = json_decode($resp, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \yii\web\ServerErrorHttpException('JSON decode error: ' . json_last_error_msg());
        }
        return $data;
    }





}

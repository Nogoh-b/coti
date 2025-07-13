<?php
namespace app\modules\v1\modules\epargne\controllers\actions\location;

use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ServerErrorHttpException;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v1\base\BaseAction;

class LocationCitiesAction extends BaseAction
{
    public $modelClass = Country::class;

    public function run($districtId)
    {
        if (!$districtId) {
            throw new BadRequestHttpException("districtId manquant");
        }

        $client = new Client([
            'baseUrl'        => Yii::$app->params['coreApiBaseUrl'],
            'requestConfig'  => ['format' => Client::FORMAT_JSON],
            'responseConfig' => ['format' => Client::FORMAT_JSON],
        ]);

        try {
            $response = $client->get("districts/{$districtId}/location-cities")->send();
        } catch (HttpClientException $e) {
            throw new ServerErrorHttpException("Impossible de joindre l'API core : ".$e->getMessage());
        }

        if (!$response->isOk) {
            throw new ServerErrorHttpException("Erreur core: ".$response->statusCode);
        }

        return $response->data;
    }
}

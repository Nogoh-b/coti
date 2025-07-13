<?php
namespace app\modules\v2\modules\epargne\controllers\actions\location;

use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ServerErrorHttpException;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v2\base\BaseAction;

class DistrictsAction extends BaseAction
{
    public $modelClass = Country::class;

    public function run($divisionId)
    {
        if (!$divisionId) {
            throw new BadRequestHttpException("divisionId manquant");
        }

        $client = new Client([
            'baseUrl'        => Yii::$app->params['coreApiBaseUrl'],
            'requestConfig'  => ['format' => Client::FORMAT_JSON],
            'responseConfig' => ['format' => Client::FORMAT_JSON],
        ]);

        try {
            $response = $client->get("divisions/{$divisionId}/district")->send();
        } catch (HttpClientException $e) {
            throw new ServerErrorHttpException("Impossible de joindre l'API core : ".$e->getMessage());
        }

        if (!$response->isOk) {
            throw new ServerErrorHttpException("Erreur core: ".$response->statusCode);
        }

        return $response->data;
    }
}

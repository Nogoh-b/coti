<?php
namespace app\modules\v1\modules\epargne\controllers\actions\location;

use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ServerErrorHttpException;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\location\models\LocationCity;

class SearchLocationCityAction extends BaseAction
{
    public $modelClass = LocationCity::class;

    public function run()
    {
        // 1) Récupérer le terme de recherche
        $q = Yii::$app->request->get('q');
        if (empty($q)) {
            throw new BadRequestHttpException("Paramètre de recherche 'q' manquant");
        }

        // 2) Récupérer skip & take, forcer des entiers
        $skip = (int) Yii::$app->request->get('skip', 0);
        $take = (int) Yii::$app->request->get('take', 10);

        // 3) Construire les query params
        $queryParams = [
            'term' => $q,
            'skip' => $skip,
            'take' => $take,
        ];

        // 4) Appel à l'API core
        $client = new Client([
            'baseUrl'        => Yii::$app->params['coreApiBaseUrl'],
            'requestConfig'  => [
                'format'  => Client::FORMAT_JSON,
                'headers' => [
                    'Authorization' => 'Bearer ' . Yii::$app->params['coreApiToken'],
                ],
            ],
            'responseConfig' => ['format' => Client::FORMAT_JSON],
        ]);
        try {
            $params = [
                'term'       => $q,
                'skip'       => $skip,
                'take'       => $take,
            ];

            $url = 'location-cities/search?' . http_build_query($params);

            Yii::info('URL Core appelée : ' . Yii::$app->params['coreApiBaseUrl'] . $url, __METHOD__);

            $response = $client
                ->get($url)
                ->addHeaders([
                    'Authorization' => 'Bearer ' . Yii::$app->params['coreApiToken'],
                    'Accept'        => 'application/json',
                ])
                ->send();


        } catch (HttpClientException $e) {
            throw new ServerErrorHttpException("Impossible de joindre l'API core : " . $e->getMessage());
        }

        // 5) Vérifier le code HTTP
        if (!$response->isOk) {
            throw new ServerErrorHttpException("Erreur core: " . $response->statusCode);
        }

        // 6) Retourner les données JSON
        return $response->data;
    }
}

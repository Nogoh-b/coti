<?php
namespace app\modules\v2\modules\epargne\controllers\actions;

use Yii;
use app\modules\v2\base\BaseAction;
use yii\httpclient\Client;
use yii\web\ServerErrorHttpException;

class ListAccountTypesAction extends BaseAction
{
    /**
     * Récupère la liste des produits d’épargne depuis le service core (savings-products).
     * @return \yii\data\ArrayDataProvider
     * @throws ServerErrorHttpException
     */
    public function run()
    {
        $client = new Client([
            'baseUrl'         => Yii::$app->params['coreApiBaseUrl'],   // ex. "https://core.example.com/v2/"
            'requestConfig'   => ['format' => Client::FORMAT_JSON],
            'responseConfig'  => ['format' => Client::FORMAT_JSON],
        ]);

        // appel GET /savings-products
        $response = $client->get('savings-products/online')->send();

        if (!$response->isOk) {
            throw new ServerErrorHttpException(
                "Erreur lors de l’appel à l’API core (savings-products) : HTTP {$response->statusCode}"
            );
        }

        // $response->data contient typiquement ['items'=>[...], 'total'=>123, ...]
        // on renvoie le provider pour pagination / filtres standard
        return $response->data;
        return $this->prepareDataProvider($response->data['data']);
    }
}

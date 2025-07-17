<?php
namespace app\modules\v2\modules\epargne\controllers\actions\location;

use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ServerErrorHttpException;
use yii\httpclient\Client;
use yii\httpclient\Exception as HttpClientException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\location\models\LocationCity;
use app\modules\v2\base\CoreApiHelper;
class SearchLocationCityAction extends BaseAction
{
    public $modelClass = LocationCity::class;
    use CoreApiHelper;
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

        $params = [
            'term'       => $q,
            'skip'       => $skip,
            'take'       => $take,
        ];

        $url = 'location-cities/search?' . http_build_query($params);
        return $this->callCore('GET', $url);
    }
}

<?php
namespace app\modules\v1\modules\epargne\controllers;

use yii\rest\Controller;

class LocationController extends Controller
{
    /**
     * on désactive le modèle ActiveRecord par défaut :
     */
    public $serializer = [
        'class'            => 'yii\rest\Serializer',
        'collectionEnvelope' => null,
    ];

    public function actions()
    {
        return [
            'countries'          => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\location\CountriesAction',
            ],
            'regions'            => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\location\RegionsAction',
            ],
            'districts'          => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\location\DistrictsAction',
            ],
            'divisions'          => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\location\DivisionsAction',
            ],
            'location-cities'    => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\location\LocationCitiesAction',
            ],
            'search-location-city' => [
                'class' => 'app\modules\v1\modules\epargne\controllers\actions\location\SearchLocationCityAction',
            ],
        ];
    }
}

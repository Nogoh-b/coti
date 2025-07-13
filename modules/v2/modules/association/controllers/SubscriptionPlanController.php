<?php

namespace app\modules\v1\modules\association\controllers;

use Yii;
use yii\rest\ActiveController;
use app\modules\v1\base\BaseActiveController;
use yii\filters\VerbFilter;
use yii\filters\ContentNegotiator;
use yii\web\Response;

class SubscriptionPlanController extends BaseActiveController
{
    public $modelClass = 'app\modules\v1\modules\association\models\SubscriptionPlans';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Réponse en JSON par défaut
        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        return $behaviors;
    }
}

<?php

namespace app\modules\v2\modules\epargne\controllers;

use app\modules\v2\base\ParamAuth;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;

class ProductMarketController extends BaseActiveController
{
    /**
     * @var string the model class name
     */
    public $modelClass = 'app\modules\v2\modules\epargne\models\ProductMarket';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Auth via token
        $behaviors['authenticator'] = [
            'class' => ParamAuth::class,
        ];

        // Access control
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'actions' => ['index', 'view', 'inactives', 'search'],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
                [
                    'actions' => ['create', 'update', 'disable', 'enable'],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
            ],
        ];

        return $behaviors;
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        $actions = parent::actions();

        // Disable default actions to use custom ones
        unset(
            // $actions['index'],
            $actions['view'],
            $actions['create'],
            $actions['delete']
        );

        return array_merge($actions, [
            /*'index' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\ListAccountTypesAction',
                'modelClass' => $this->modelClass,
            ],*/
            'view' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\products\ViewProductAction',
                'modelClass' => $this->modelClass,
            ],
            'create' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\products\CreateProductAction',
                'modelClass' => $this->modelClass,
            ],
            /*'update1' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\products\UpdateProductAction',
                'modelClass' => $this->modelClass,
            ],*/
            'disable' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\products\DisableProductAction',
                'modelClass' => $this->modelClass,
            ],
            'enable' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\products\EnableProductAction',
                'modelClass' => $this->modelClass,
            ],
            'inactives' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\products\ListDisabledProductsAction',
                'modelClass' => $this->modelClass,
            ],
            'search' => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\products\SearchProductsAction',
                'modelClass' => $this->modelClass,
            ],
        ]);
    }
}

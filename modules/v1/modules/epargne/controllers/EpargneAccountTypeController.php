<?php
namespace app\modules\v1\modules\epargne\controllers;

use app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;

class EpargneAccountTypeController extends BaseActiveController
{
    /**
     * @var string le nom de la classe de modèle
     */
    public $modelClass = 'app\modules\v1\modules\epargne\models\EpargneAccount';

    /**
     * Désactive les actions par défaut et
     * ne garde qu'index pour lister les types.
     */
    public function actions()
    {
        $actions = parent::actions();
        unset(
            $actions['index'],
            $actions['view'],
            $actions['create'],
            $actions['update'],
            $actions['delete']
        );

        // on redéfinit index pour notre action custom
        $actions['index'] = [
            'class'      => 'app\modules\v1\modules\epargne\controllers\actions\epargne\ListAccountTypesAction',
            'modelClass' => $this->modelClass,
        ];

        return $actions;
    }
}

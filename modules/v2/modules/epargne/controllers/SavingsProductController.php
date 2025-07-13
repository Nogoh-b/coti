<?php
namespace app\modules\v1\modules\epargne\controllers;

use app\modules\v1\base\BaseActiveController;

class SavingsProductController extends BaseActiveController
{
    public function actions()
    {
        $actions = parent::actions();
        // on supprime l’index par défaut
        unset($actions['index']);
        // on le remplace par notre ListSavingsProductsAction
        $actions['index'] = [
            'class' => 'app\modules\v1\modules\epargne\controllers\actions\epargne\ListSavingsProductsAction',
        ];
        return $actions;
    }
}

<?php
namespace app\modules\v2\modules\epargne\controllers;

use app\modules\v2\base\BaseActiveController;

class SavingsProductController extends BaseActiveController
{
    public function actions()
    {
        $actions = parent::actions();
        // on supprime l’index par défaut
        unset($actions['index']);
        // on le remplace par notre ListSavingsProductsAction
        $actions['index'] = [
            'class' => 'app\modules\v2\modules\epargne\controllers\actions\epargne\ListSavingsProductsAction',
        ];
        return $actions;
    }
}

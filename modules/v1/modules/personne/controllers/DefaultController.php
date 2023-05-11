<?php

namespace app\modules\v1\modules\personne\controllers;

use yii\rest\Controller;

/**
 * Default controller for the `person` module
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return  'Person v1';
    }
}

<?php

namespace app\modules\v1\modules\association\controllers;

use yii\rest\Controller;

/**
 * Default controller for the `association` module
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return 'association v1';
    }
}

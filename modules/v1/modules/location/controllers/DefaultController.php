<?php

namespace app\modules\v1\modules\v1\location\controllers;

use yii\web\Controller;

/**
 * Default controller for the `location` module
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }
}

<?php

namespace app\modules\v1\modules\apps\controllers;

use yii\web\Controller;

/**
 * Default controller for the `app` module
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

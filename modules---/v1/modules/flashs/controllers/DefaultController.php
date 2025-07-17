<?php

namespace app\modules\v1\modules\flashs\controllers;

use yii\web\Controller;

/**
 * Default controller for the `flashs` module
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

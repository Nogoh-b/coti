<?php

namespace app\modules\v2\modules\loans\controllers;

use yii\web\Controller;

/**
 * Default controller for the `loans` module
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

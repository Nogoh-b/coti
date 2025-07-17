<?php

namespace app\modules\v1\modules\epargne\controllers;

use yii\rest\Controller;

/**
 * Default controller for the `epargne` module
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return "Api épargne v1.0";
    }
}

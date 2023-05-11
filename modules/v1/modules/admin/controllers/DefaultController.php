<?php

namespace app\modules\v1\modules\admin\controllers;

use yii\rest\Controller;

/**
 * Default controller for the `admin` module
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return 'Admin v1' ;
    }
}

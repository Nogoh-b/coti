<?php

namespace app\modules\v2\controllers;

use app\modules\v2\base\BaseActiveController;

/**
 * Default controller for the `v1` module
 */
class DefaultController extends BaseActiveController
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return  'Welcome to Mendo-coti  API V1';
    }
}

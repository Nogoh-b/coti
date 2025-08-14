<?php

namespace app\modules\v1\modules\controllers;

use yii\rest\Controller;

/**
 * Class DefaultController
 * @package app\modules\v1\modules\controllers
 * @author hugues cédric ngbwahugues@gmail.com
 * @copyright Mendolearn Ltd
 * @version v1.0.0
 */
class DefaultController extends Controller
{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return 'v2';
    }
}

<?php

namespace app\modules\v2\modules\i18n\controllers;

use Yii;
use yii\rest\Controller;

/**
 * Default controller for the `location` module
 */
class DefaultController extends Controller
{
    //public $modelClass = 'app\modules\v2\modules\account\models\User';
    
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return Yii::t('app', 'Welcome to i18n module!');
    }
    
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionSetLanguage($lang = '')
    {
        \Yii::$app->language = $lang;
        return Yii::t('app', 'Welcome ...!');
    }
}

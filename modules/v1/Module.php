<?php

namespace app\modules\v1;

/**
 * v1 module definition class
 */
class Module extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\v1\controllers';

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        $this->modules = require __DIR__ . '/config/modules.php';
        //set user language coming from header request.
        \Yii::$app->language = $this->getUserLanguage();

        /**
         * Initialisation de la Class d'authentification du module
         */
       \Yii::$app->set('user', [
           'class'=>'yii\web\User',
           'identityClass' => 'app\modules\v1\modules\account\models\User',
           'enableAutoLogin' => false,//disable cookie-based login
           'enableSession' => false,//disable session-based login
           'loginUrl' => null,
       ]);
    }

    /**
     * @return string
     */
    public function getUserLanguage()
    {
        $count = count(\Yii::$app->request->acceptableLanguages);
        return $count > 0 ? \Yii::$app->request->acceptableLanguages[0] : '';
    }
}

<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use Yii;
use yii\base\Model;
use yii\db\ActiveRecord;
use app\modules\v2\modules\account\models\PasswordResetRequestForm;
use yii\web\ServerErrorHttpException;
use yii\rest\ViewAction;

/**
 * users/login
 * 
 * 
 * Ce service permet de recupérer le mot de passe oublié.
 *
 * - **Url** : `POST serverUrl/v2/users/login`
 * - **Paramètres** : `email`.
 * - **Résultat** : `boolean` 'TRUE|FALSE'.
 * - **Exemple** : 
 * 
 * 
 */
class ForgotPasswordAction extends \app\modules\v2\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new PasswordResetRequestForm();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
            if($model->sendEmail()){return true;}
            $this->serverError("Impossible d\'envoyer un email à l\'adresse :$model->email");            
        }
        return $model;  
    }
}

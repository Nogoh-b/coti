<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use app\modules\v2\modules\account\models\LoginForm;
use Yii;
use yii\base\Model;
use yii\db\ActiveRecord;
use app\modules\v2\modules\account\models\ResetPasswordForm;
use yii\rest\ViewAction;
use yii\base\InvalidParamException;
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
class CheckPinLoginAction extends \app\modules\v2\base\BaseAction
{
    
    public function run($token) 
    {
        /*@var $model Model*/
        $model = new LoginForm();
        if(!$model->findByLoginTokenNumber($token)){
            //throw new InvalidParamException('Reset token cannot be blank.');
            $model->addErrors(['Token cannot be blank or invalid.']);
            return $model;
        }
        
        $user = $model->loginPin();
        if (!$user) {
            // envoie du mail
            $this->serverError();
        }
        return $user ;
    }
      
    
}

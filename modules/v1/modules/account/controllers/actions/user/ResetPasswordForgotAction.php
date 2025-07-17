<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use Yii;
use yii\base\Model;
use yii\db\ActiveRecord;
use app\modules\v1\modules\account\models\ResetPasswordForm;
use yii\rest\ViewAction;
use yii\base\InvalidParamException;
/**
 * users/login
 * 
 * 
 * Ce service permet de recupérer le mot de passe oublié.
 *
 * - **Url** : `POST serverUrl/v1/users/login`
 * - **Paramètres** : `email`.
 * - **Résultat** : `boolean` 'TRUE|FALSE'.
 * - **Exemple** : 
 * 
 * 
 */
class ResetPasswordForgotAction extends \app\modules\v1\base\BaseAction
{
    
    public function run($token) 
    {
        /*@var $model Model*/
        $model = new ResetPasswordForm();
        if(!$model->findByPasswordResetToken($token) AND !$model->findByPasswordResetTokenNumber($token)){
            //throw new Inval.idParamException('Reset token cannot be blank.');
            $model->addErrors(['Reset token cannot be blank or invalid.']);
            return $model;
        }
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
            if($model->resetPassword()){return true;}
            $this->serverError();
        }
        return $model;  
    }
      
    
}

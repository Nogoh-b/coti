<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use Yii;
use yii\base\Model;
use yii\db\ActiveRecord;
use app\modules\v2\modules\account\models\PasswordResset;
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
class ResetPasswordAction extends \app\modules\v2\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new PasswordResset();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
            if($model->resetPassword()){return true;}
            $this->serverError();
        }
        return $model;  
    }
      
    
}

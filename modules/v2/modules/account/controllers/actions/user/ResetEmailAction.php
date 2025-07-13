<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use Yii;
use yii\base\Model;
use yii\db\ActiveRecord;
use app\modules\v2\modules\account\models\EmailReset;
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
class ResetEmailAction extends \app\modules\v2\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new EmailReset();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        
        if ($model->validate())
        {
            if ($model->resetEmail() ) {return TRUE ; }
            $this->serverError();
        }
        return $model;  
    }
      
    
}

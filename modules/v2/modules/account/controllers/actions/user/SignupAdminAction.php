<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use app\modules\v1\modules\account\models\SignupForm;

class SignupAdminAction extends \app\modules\v1\base\BaseAction
{

    /**
     * Fonction pour se déconnecter de l'API: Ceci en suppriment le Token encours 
    * @return arrayJson Valeur de l'état True ou False 
    * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
    * @version V1.0.1
    * @copyright (c) 2024, coti.mendo.cm
     */
    public function run()
    {
        if(SignupForm::ADMIN_SIGNUP_YES==0){
            return   $this->Unauthorize();
        }
        
        //load user post data
        $signupForm = new SignupForm(['scenario'=>SignupForm::SCENARIO_SIGNUP_ADMIN]);
        $signupForm->attributes =  \Yii::$app->request->post();
        $signupForm->role = SignupForm::TYPE_ACCOUNT_ADMIN;
        $signupForm->fiol = 0;
        return $signupForm->signup();
    }
    
    
    
}

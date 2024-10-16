<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use app\modules\v1\modules\account\models\SignupForm;
use app\modules\v1\modules\member\models\Personne;

class SignupAssociationAction extends \app\modules\v1\base\BaseAction
{

    /**
     * Fonction pour se déconnecter de l'API: Ceci en suppriment le Token encours 
    * @return arrayJson Valeur de l'état True ou False 
    * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
    * @version V1.0.1
    * @copyright (c) 2019, www.mendolearn.com
     */
    public function run()
    {
        
        //load user post data
        $signupForm = new SignupForm(['scenario'=>SignupForm::SCENARIO_SIGNUP_ASSOCIATION]);
        $signupForm->attributes =  \Yii::$app->request->post();
        $signupForm->role = SignupForm::TYPE_ACCOUNT_STRUCTURE;
        $signupForm->fiol = 0;

        if(isset($_GET['codeParrain']) AND Personne::findOne(['code'=>$_GET['codeParrain']])!=null){
            $signupForm->codeParrain = $_GET['codeParrain'];
        }
        return $signupForm->signup();
    }
    
    
    
}

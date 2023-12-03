<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use app\modules\v1\modules\account\models\SignupForm;

class SignupSubAssociationAction extends \app\modules\v1\base\BaseAction
{

    /**
     * Fonction pour creer une sous struture dans celle qui est connectée
    * @return arrayJson Valeur de l'état True ou False 
    * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
    * @version V1.0.2
    * @copyright (c) 2019, www.mendolearn.com
     */
    public function run()
    {
        
        //load user post data
        $signupForm = new SignupForm(['scenario'=>SignupForm::SCENARIO_SIGNUP_SUB_ASSOCIATION]);
        $signupForm->attributes =  \Yii::$app->request->post();
        $signupForm->parentStructureId =  \Yii::$app->user->id;
        $signupForm->role = SignupForm::TYPE_ACCOUNT_STRUCTURE;
        $signupForm->fiol = 0;
        return $signupForm->signup();
    }
    
    
    
}

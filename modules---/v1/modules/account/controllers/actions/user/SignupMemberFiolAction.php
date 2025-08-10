<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use app\modules\v1\modules\account\models\SignupForm;

class SignupMemberFiolAction extends \app\modules\v1\base\BaseAction
{

    
    public function run()
    {
        //load user post data
        $signupForm = new SignupForm(['scenario'=>SignupForm::SCENARIO_SIGNUP_MEMBER_PARRAIN]);
        $signupForm->attributes =  \Yii::$app->request->post();
        $signupForm->role = SignupForm::TYPE_ACCOUNT_PERSON;
        $signupForm->fiol = 1;
        return $signupForm->signupFiolParrain();
    }
    
    
    
}

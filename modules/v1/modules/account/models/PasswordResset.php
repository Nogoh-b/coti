<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v1\modules\account\models;
use Yii;
use yii\base\Model;
use app\components\SwiftMailer;
/**
 * Description of PasswordResset
 *@author ngbwahugues@gmail.com
 */

class PasswordResset extends Model {
    
    public  $new_password;
   // public  $newpasswordagain;
    public  $password;

    public function rules()
    {
        return [
            [['password', 'new_password'], 'required'],
            [['password', 'new_password'], 'string','min'=>6, 'max' => 45],
            [['password'], 'validatePassword'],
            //[['newpassword'], 'validateAllPassword'],
        ];
    }
    /**
     * 
     */
    public function validatePassword()
    {
        $user = User::findIdentity(Yii::$app->user->id);
        if (!$user || !$user->validatePassword($this->password)) {
            $this->addError('password', 'Mot de passe Incorrecte.');
        }
    }
  
    /**
     * 
     * @return type
     */
    public function resetPassword()
    {
        $user = User::findIdentity(Yii::$app->user->id);
        $user->setPassword($this->new_password);
        return $user->save(false) ? SwiftMailer::notifyUsers([$user],Yii::t('app', 'Update Password to {appId}.', ['appId' => Yii::$app->id]) , '...',null, 'password-reset') : false;
    }

}

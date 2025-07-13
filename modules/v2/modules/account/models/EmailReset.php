<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v2\modules\account\models;
use Yii;
use yii\base\Model;
/**
 * Description of EmailResset
 *
 * @author spider
 */
class EmailReset extends Model {
    
    public  $email;
    
    public function rules()
    {
        return [
            [['email'], 'required'],
            [['email'], 'email'],
            ['email', 'unique', 'targetClass' => 'app\modules\v2\modules\account\models\User', 'message' => 'This Email adress has already been taken.'],

        ];
    }
    public function resetEmail()
    {
        $user = User::findIdentity(Yii::$app->user->id);
        $user->setEmail($this->email);
        return $user->save(false)? $this->sendEmail($user) :  false;
    }
    
    public function sendEmail($user)
    {
            
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'email-reset';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = Yii::t('app', 'Update Email Adress to {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers([$user], $viewName);
    }
}

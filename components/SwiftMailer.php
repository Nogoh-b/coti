<?php

/**
 * Swift mailer Transports config
 */

namespace app\components;

use Yii;
use app\modules\v1\modules\account\models\ContactForm;

class SwiftMailer
{
    
    public static function getSmtpTransport($username, $password, $encryption = 'ssl' )
    {

        $ports ['tls'] = 587;
        $ports ['ssl'] = 465;

        return [
                'class' => 'Swift_SmtpTransport',
                'host' => 'vshp3.clo.xelgrp.com',
                'username' => $username,
                'password' => $password,
                'port' => $ports[$encryption],
                'encryption' => $encryption,

                 //'smtpauth'=>true,

        ];
    }    

    public static function getSmtpTransport_1($username = 'ses-smtp-user.20250624-170136', 
                                            $password = 'BAU5D/YKV4VuHNBTMeCaVk+Q/SjSTQcWAo/DjOvfEojs', 
                                            $encryption = 'ssl' )
    {

        $ports ['tls'] = 587;
        $ports ['ssl'] = 465;

        return [
                'class' => 'Swift_SmtpTransport',
                'host' => 'email-smtp.us-east-1.amazonaws.com',
                'username' => $username,
                'password' => $password,
                'port' => $ports[$encryption],
                'encryption' => $encryption,

                 //'smtpauth'=>true,

        ];
    }

    public static function sendMail($messageAttributes, $attachPaths, array $toEmails, $username, $password, $viewName, $params=[])
    {
        $model = new ContactForm();
        
        $model->attributes = $messageAttributes;
        $model->attachPaths = $attachPaths;
        
        Yii::$app->mailer->setTransport(SwiftMailer::getSmtpTransport($username, $password));
        
        if ($model->validate())
        {
            return $model->contact($toEmails, $viewName, $params);
        }
        return $model;
    }
    
    public static function notifyUsers(array $users, $subject, $body, $attachPaths=null, $viewName = null, $params=[], $from = 'noreplyEmail' )
    {
        $model = new ContactForm();
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = $subject;
        $model->body = $body;
        $model->attachPaths = $attachPaths;
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers($users, $viewName, $params);
    }
    
}

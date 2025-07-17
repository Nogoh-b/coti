<?php


namespace app\modules\v1\components;

use app\models\ContactForm;
use Yii;

/**
 * Make all methods for all actions the file manage mail 
 *
 * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
 * @version V1.0.0
 * @copyright (c) 2024,  Ngbwa Hugues
 */
class Mail {
    CONST TEMPLATE_MAIL_SEND_LOANS_OK = 'validate-deposit-loans-ok';
    CONST TEMPLATE_MAIL_SEND_LOANS_PENDING = 'validate-deposit-loans-pending';
    CONST TEMPLATE_MAIL_RESET_PASSWORD = 'password-reset';
    CONST TEMPLATE_MAIL_RESET__PASSWORD_TOKEN = 'password-reset-TOKEN';
    CONST TEMPLATE_MAIL_FORGET_PASSWORD = 'password-reset-forget';
    CONST TEMPLATE_MAIL_RESET_PHONE = 'phone-reset';
    CONST TEMPLATE_MAIL_RESET_EMAIL = 'email-reset';
    CONST TEMPLATE_MAIL_LOGIN = 'login';
    CONST TEMPLATE_MAIL_LOGIN_PIN = 'login-pin';
    CONST TEMPLATE_MAIL_TANSACTION_SEND_TO_BANK = 'transaction-send-bank';
    CONST TEMPLATE_MAIL_TANSACTION_SEND_RECEIVE = 'transaction-send-receive';
    CONST TEMPLATE_MAIL_UPDATE_DATA_OPERATOR = 'update-data-operator-pin';
    CONST TEMPLATE_MAIL_WELCOME = 'welcome';
    CONST TEMPLATE_MAIL_DELETE_DATA_ACCOUNT = 'delete-data-account';
    CONST TEMPLATE_MAIL_DELETE_ACCOUNT = 'delete-account';
    CONST SUBJECT_MAIL_DEPOSIT_LOANS = Yii::t('app', 'Validate your Deposit of loans action to {appId}.', ['appId' => Yii::$app->id]);
    CONST SUBJECT_MAIL_DEPOSIT_SALARY = Yii::t('app', 'Validate your Deposit of salary action to {appId}.', ['appId' => Yii::$app->id]);

    public static function sendEmail($datas,$viewName,$subject,$user_to_first,$user_to_seconde=null)
    {
        
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];
        $model->subject = $subject;
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        $model->contactUsers1($user_to_first, $viewName,[],$datas);
        if($user_to_seconde != null){
            $model->contactUsers1($user_to_seconde, $viewName,[],$datas);
        }
       
        return true ;
    }
}

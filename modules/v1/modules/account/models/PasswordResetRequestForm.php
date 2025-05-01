<?php
namespace app\modules\v1\modules\account\models;

use Yii;
use yii\base\Model;
use app\modules\v1\modules\account\models\ContactForm;
/**
 * Password reset request form
 */
class PasswordResetRequestForm extends Model
{
    public $email;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'exist',
                'targetClass' => '\app\modules\v1\modules\account\models\User',
                'filter' => ['status' => User::STATUS_ACTIVE],
                'message' => 'Aucun compte ne correspond à cette adresse Email.'
            ],
        ];
    }

    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return bool whether the email was send
     */
    public function sendEmail()
    {
        /* @var $user User */
        $user = User::findOne([
            'status' => User::STATUS_ACTIVE,
            'email' => $this->email,
        ]);

        if (!$user) {
            return false;
        }
        
        ///if (!User::isPasswordResetTokenValid($user->password_reset_token)) {
            $user->generatePasswordResetToken();
            $user->generatePasswordResetTokenNumber();
            if (!$user->save(false)) {
                return false;
            }
        //}
            
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'password-reset-token';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = Yii::t('app', 'Reset your password to {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers([$user], $viewName);
    }
}

<?php
namespace app\modules\v1\modules\account\models;

use yii;
use yii\base\Model;
use yii\base\InvalidParamException;
use app\components\SwiftMailer;
/**
 * Password reset form
 */
class ResetPasswordForm extends Model
{
    public $password;

    /**
     * @var \modules\v1\modules\account\models\User
     */
    private $_user;


    /**
     * @param $token
     * @return bool
     */
    public function findByPasswordResetToken($token) {
        $this->_user = User::findByPasswordResetToken($token);
        if (!$this->_user) {
           RETURN FALSE;
        }
        return true;
    }

    /**
     * @param $tokenNumber
     * @return bool
     */
    public function findByPasswordResetTokenNumber($token) {
        $this->_user = User::findByPasswordResetTokenNumber($token);
        if (!$this->_user) {
           RETURN FALSE;
        }
        return true;
    }
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['password', 'required'],
            ['password', 'string', 'min' => 6],
        ];
    }

    /**
     * Resets password.
     *
     * @return bool if password was reset.
     */
    public function resetPassword()
    {
        $user = $this->_user;
        $user->setPassword($this->password);
        $user->removePasswordResetToken();

        return $user->save(false) ? SwiftMailer::notifyUsers([$user],Yii::t('app', 'Define a new password to {appId}.', ['appId' => Yii::$app->id]) , '...',null, 'password-reset-forgot') : false;
    }
}

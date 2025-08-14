<?php

namespace app\modules\v2\modules\account\models;

use app\components\StringManager;
use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property User|null $user This property is read-only.
 *
 */
class LoginForm extends \app\modules\v2\base\BaseModel
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = false;



    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // email adress and password are both required
            [['username', 'password'], 'required'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
           // ['email', 'email'],
            ['username', 'string'],
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            
            if (!$user ) {
                //$this->addError($attribute, "This user as been desable or dones't exist ");
                $this->addError($attribute, "This user dones't exist or desable account ");
            }elseif (!$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Incorrect password try again !');
            }
        }
    }

    /**
     * @param $tokenNumber
     * @return bool
     */
    public function findByLoginTokenNumber($token) {
        $this->_user = User::findByLoginTokenNumber($token);
        if (!$this->_user) {
           RETURN FALSE;
        }
        return true;
    }
      /**
     * Generates new password reset token
     */
    public function generateTokenNumber()
    {
      
       do {
            $number = StringManager::generateNumberRand(5);
       } while (User::findByLoginTokenNumber($number)!= null);
       $user = User::findIdentity(Yii::$app->user->id);
       $user->login_token_number = $number ;
       $user->save();
       $this->sendEmail($number);
       return true ;
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool|string whether the user is logged in successfully
     */
    public function loginPin($runValidation = true)
    {
            $user = $this->getUser();
        if(Yii::$app->user->login($user, $this->rememberMe ? Yii::$app->params['rememberMeDeadlines'] : 0))
        {
            $accessToken= AccessToken::createAccesstoken($user->id);
            if(!$accessToken){
                return false;
            }
            //$user['auth_key']=AuthToken::refreshAuthToken($user->id);
            $user['access_token']=$accessToken->token;
            return $user;
        }
        return false;
    } 
    public function login($runValidation = true)
    {
        if (!$runValidation || $this->validate())
        {
            $user = $this->getUser();
            if(Yii::$app->user->login($user, $this->rememberMe ? Yii::$app->params['rememberMeDeadlines'] : 0))
            {
                $accessToken= AccessToken::createAccesstoken($user->id);
                if(!$accessToken){
                    return false;
                }
                //$user['auth_key']=AuthToken::refreshAuthToken($user->id);
                $user['access_token']=$accessToken->token;
                return $user;
            }
        }
        return false;
    } 
    public function loginDesable($runValidation = true)
    {
        if (!$runValidation || $this->validate())
        {
            $user = $this->getUserDesable();
            if(Yii::$app->user->login($user, $this->rememberMe ? Yii::$app->params['rememberMeDeadlines'] : 0))
            {
                $accessToken= AccessToken::createAccesstoken($user->id);
                if(!$accessToken){
                    return false;
                }
                //$user['auth_key']=AuthToken::refreshAuthToken($user->id);
                $user['access_token']=$accessToken->token;
                // desable send delete account
                $model = §DeletedAccountUser::isSendDelete($user['auth_key']) ;
                 !$model ? false : $model->desableRequest();
                // Actived account user
               // $user = User::findByEmail($this->username);
                $user->status = User::STATUS_ACTIVE ;
                $user->save(false);
            
                return $user;
            }
        }
        return false;
    }

    /**
     * Finds user by [[email|phone]]
     *
     * @return User|null
     */
    public function getUser()
    {
        if ($this->_user === false) {
            
            $this->_user = User::findByEmail($this->username);//if it is phone number send

            if ($this->_user === null) {
                return false ;
            }
            /*if ($this->_user === null) {
                $this->_user = User::findByPhone($this->username);
                return $this->_user;
            }*/
            
        }

        return $this->_user;
    }
    public function getUserDesable()
    {
        if ($this->_user === false) {
            
            $this->_user = User::findByEmailDesable($this->username);//if it is phone number send

            if ($this->_user === null) {
                return false ;
            }
            /*if ($this->_user === null) {
                $this->_user = User::findByPhone($this->username);
                return $this->_user;
            }*/
            
        }

        return $this->_user;
    }
    public function setUser($user)
    {

        return $this->_user = $user;
    }
    public function sendEmail($pinAccess)
    {
        $data = [
            'name'=>'Mmeber',
            'pin'=>$pinAccess
        ];
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'login-pin';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = Yii::t('app', 'Want to login in to {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers1($this->_user, $viewName,[],$data);
    }
    /*protected function sendLoginMail()
    {
        if ($this->_user == null)
            return false;

        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'login';

        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = Yii::t('app', 'Your Login to {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';

        $password = Yii::$app->params[$from]['pass'];

        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));

        return $model->contactUsers([$this->_user], $viewName);
    }*/
}

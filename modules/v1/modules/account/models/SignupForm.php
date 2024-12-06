<?php
namespace app\modules\v1\modules\account\models;

use app\components\VerifyEmail;
use app\modules\v1\modules\rbac\models\AuthAssignment;
use yii\base\Model;
use Yii;
use yii\base\Security;
use yii\web\ServerErrorHttpException;

use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\account\models\LoginForm;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\institutions\models\Institution;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\schoolParams\models\Category;
use app\components\StringManager;
use app\modules\v1\modules\association\models\DataSendToBankStructure;
use app\modules\v1\modules\member\models\Parrainage;

/**
 * Signup form
 */
class SignupForm extends \app\modules\v1\base\BaseModel
{
    //---- USER STATUS
    const STATUS_DELETED = 0;
    const STATUS_ACTIVE = 10;
    //---- ADMIN CREATED STATUS
    const ADMIN_SIGNUP_YES = 0;

    //--- TYPE ACCOUNT

    const TYPE_ACCOUNT_ASSOC = 'association';
    const TYPE_ACCOUNT_STRUCTURE = 'structure'; 
    const TYPE_ACCOUNT_SUB_STRUCTURE = 'sub_structure'; 
    const TYPE_ACCOUNT_PERSON = 'member';
    const TYPE_ACCOUNT_ENTERPRISE = 'enterprise';
    const TYPE_ACCOUNT_ADMIN = 'admin_coti';
    
    //--- TYPE SCENARIO
    const SCENARIO_SIGNUP_MEMBER = 'member';
    const SCENARIO_SIGNUP_ASSOCIATION = 'association';
    const SCENARIO_SIGNUP_SUB_ASSOCIATION = 'sub_association';
    const SCENARIO_SIGNUP_ADMIN = 'admin';
    const SCENARIO_SIGNUP_MEMBER_PARRAIN ="parrain";

    const UNKNOW_ERROR = 'The operation failed for an unknown reason.';
    const PASSWORD_DEFAULT_ADRESS = 'mendocoti';
    
    public $name;
    public $districtId;
    
    public $first_name;
    public $birth_day;
    public $gender;
    
    public $email;
    public $phone1;
    public $password;
    public $role;
    public $status;
    public $fiol;
    public $parentStructureId;
    public $catgoryDocumentId;
    public $codeParrain;
    
    private $_user = null;
    private $_userProfile = null;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['email', 'password', 'name', 'first_name', 'birth_day', 'gender','phone1'], 'required', 'on' => self::SCENARIO_SIGNUP_MEMBER],
            [['name', 'first_name', 'birth_day', 'gender'], 'required', 'on' => self::SCENARIO_SIGNUP_MEMBER_PARRAIN],
            [['email', 'password'], 'required', 'on' => self::SCENARIO_SIGNUP_ADMIN],
            [['email','password','phone1', 'name', 'districtId','catgoryDocumentId'], 'required', 'on' => self::SCENARIO_SIGNUP_ASSOCIATION],
            [['email','password','phone1', 'name', 'districtId','parentStructureId'], 'required', 'on' => self::SCENARIO_SIGNUP_SUB_ASSOCIATION],
            ['role', 'in', 'range' => [self::TYPE_ACCOUNT_ADMIN, self::TYPE_ACCOUNT_STRUCTURE, self::TYPE_ACCOUNT_SUB_STRUCTURE,self::TYPE_ACCOUNT_PERSON ]],
            ['status', 'in', 'range' => [self::STATUS_DELETED, self::STATUS_ACTIVE]],
            [['email','name','first_name','birth_day','codeParrain'], 'string', 'max' => 255],
            ['fiol', 'in', 'range' => [0,1]],
            //['email', 'emailExist', 'message' => "This email address doesn't exist."],
            ['phone1', 'phoneExist'],
            ['email', 'trim'],
            ['email', 'email'],
            ['gender', 'string', 'max' => 1],
            ['phone1', 'string', 'max' => 45],
           // ['sex', 'in', 'range' => [Personne::SEX_ACTOR_FEMALE, Personne::SEX_ACTOR_MALE]],
            
            ['email', 'unique', 'targetClass' => 'app\modules\v1\modules\account\models\User', 'message' => 'This email address has already been taken.'],
           // ['phone1', 'unique', 'targetClass' => 'app\modules\v1\modules\member\models\Personne', 'message' => 'This phone number has already been taken.'],
    
            ['password', 'string', 'min' => 6, 'message' => 'Passwor must contant minimum six char .'],
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        
        $scenarios += [
            self::SCENARIO_SIGNUP_MEMBER => ['email','phone1', 'password', 'name', 'first_name', 'birth_day', 'gender'],
            self::SCENARIO_SIGNUP_MEMBER_PARRAIN => ['phone1', 'name', 'first_name', 'birth_day', 'gender'],
            self::SCENARIO_SIGNUP_ASSOCIATION => ['email','phone1','password', 'name', 'districtId','catgoryDocumentId','description'],
            self::SCENARIO_SIGNUP_ADMIN => ['email','password'],
            self::SCENARIO_SIGNUP_SUB_ASSOCIATION => ['email','phone1','password', 'name', 'districtId','parentStructureId']
        ];
        
        return $scenarios;
    }

    /**
     * @param $attribute Vérification si l'adresse Email renseignée existe belle et bien avant de l'enregistrer
     */
    public function emailExist($attribute){
        // Initialize library class
        $mail = new VerifyEmail();
        //Set the timeout value on stream
            $mail->setStreamTimeoutWait(3);
        //Set debug output mode
            $mail->Debug= FALSE;
            $mail->Debugoutput= 'html';

        //Set email address for SMTP request
            $mail->setEmailFrom(Yii::$app->params['noreplyEmail']['username']);
        //Check if email is valid and exist
        if(!$mail->check($this->email)){
            $this->addError($attribute, 'This email address doesn\'t exist.');
        }
    }

    public function phoneExist($attribute){
        // Initialize library class
        if(Personne::findOne(['phone1'=>$attribute])!=null OR Associations::findOne(['phone1'=>$attribute])!=null ){
            $this->addError($attribute, 'This phone number has already been taken.');
        }
    }

        /**
     * Signs user up.
     *
     * @return User|null the saved model or null if saving fails
     */
    public function signup()
    {
        
            $this->setUserProfile();
        
        //validation du formulaire d'inscription
        if (!$this->validate())
        {
                return $this;
        }
        
        
        //Formulaire d'inscription validé ...

        //création du model user et enregistrement des infos globales de l'utilsateur en cour de création.
        $this->createUser();
        
        //utilisateur créé et enregistré avec succès
       
        //création et enregistrement d'un profile pour l'utilisateur en cours de création.
        $this->createUserProfile();
        
         //profile créé et enregistré avec succès
        if($this->_user->fiol){
            return $this->_userProfile ;
        }
        //notification de l'utilsateur par un email de bienvenu.
        if(! $this->sendWelcomeMail())
        {
            // echec d'envoie dde l'email de bienvenu.
            //$this->serverError("Impossible d\'envoyer un email à l\'adresse :$this->email");      
            
            $this->addError('email', Yii::t('app','email invalide ou pas de connexion internet.'));
            // On peut supprimer l'utilisateur qui vient d'être créé
            return $this;
        }
        
        //logger l'utilisateur
         
        $this->login();
        $this->_user->expires_at= (string)$this->_user->expires_at;

        return ['user'=>$this->_user, 'profil'=>$this->_userProfile];
    }
    public function signupFiolParrain()
    {
        $this->setUserProfileFiol();

        
        //validation du formulaire d'inscription
        if (!$this->validate())
        {
                return $this;
        }
        
        
        //Formulaire d'inscription validé ...

        //création du model user et enregistrement des infos globales de l'utilsateur en cour de création.
        $this->createUserFiol();
        
        //utilisateur créé et enregistré avec succès
       
        //création et enregistrement d'un profile pour l'utilisateur en cours de création.
        $userFiol = $this->createUserProfileFiol();
        
        if(!$userFiol){
            return $userFiol ;
        }
        
         //profile créé et enregistré avec succès
        return $this->_userProfile;
    }
    
    protected function setUserProfile()
    {
        switch ($this->role)
        {
            case User::TYPE_ACCOUNT_STRUCTURE:        
                $this->_userProfile = new Associations();   
                                        
                $this->scenario = self::SCENARIO_SIGNUP_ASSOCIATION;
                                            
                break;
            case User::TYPE_ACCOUNT_ENTREPRISE:        
                $this->_userProfile = new Associations();   
                                        
                $this->scenario = self::SCENARIO_SIGNUP_ASSOCIATION;
                                            
                break;
            case User::TYPE_ACCOUNT_SUB_STRUCTURE:        
                $this->_userProfile = new Associations();   
                                        
                $this->scenario = self::SCENARIO_SIGNUP_SUB_ASSOCIATION;
                                            
                break;
            case User::TYPE_ACCOUNT_PERSON :   
                $this->_userProfile  = new Personne();
                                            
                $this->scenario = self::SCENARIO_SIGNUP_MEMBER;
                                            
                break;
            default :  // groupe invalide
        }
    }
    protected function setUserProfileFiol()
    {  
        
        $this->_userProfile  = new Personne();
        $this->scenario = self::SCENARIO_SIGNUP_MEMBER_PARRAIN;
    }

    protected function createUser()
    {
        $this->_user = new User(['scenario' => User::SCENARIO_CREATE]);
        $this->_user->attributes = $this->attributes;
        
        $this->_user->setPassword($this->password);
        
        $this->_user->generateAuthKey();
        $this->_user->createAccesstoken();
        
        //enregistrement du model user
        if ($this->_user->save(false))
        {
            // affectation du rôle de l'utilisateur
            AuthAssignment::assignAuth($this->_user->id);
            return true;
        }
        throw new ServerErrorHttpException(Yii::t('app', self::UNKNOW_ERROR));
    }
    
    protected function createUserProfile()
    {
     
        if($this->role == self::TYPE_ACCOUNT_ADMIN){
            return true;
        }
        $this->_userProfile->attributes = $this->attributes;
        $this->_userProfile->id = $this->_user->id;
        if($this->_userProfile->save(false))
        { 
            // save data bank if sub_structure
            if($this->role == self::TYPE_ACCOUNT_SUB_STRUCTURE){
                DataSendToBankStructure::setDataBankSUbStrtucture($this->_userProfile->id);
            }
            return true;
        }        
        $this->_user->delete();        
        throw new ServerErrorHttpException(Yii::t('app', self::UNKNOW_ERROR));;  
    }
    protected function createUserFiol()
    {
        $this->_user = new User(['scenario' => User::SCENARIO_CREATE]);
        $this->_user->attributes = $this->attributes;
     
        $this->_user->setPassword(self::PASSWORD_DEFAULT_ADRESS);
        $this->_user->email = "coti-".StringManager::setToken()."@mendo.cm";
       
        $this->_user->generateAuthKey();
        $this->_user->createAccesstoken();
        
        //enregistrement du model user
        if ($this->_user->save(false))
        {
            // affectation du rôle de l'utilisateur
            AuthAssignment::assignAuth($this->_user->id);
            return true;
        }
        throw new ServerErrorHttpException(Yii::t('app', self::UNKNOW_ERROR));
    }
    
    protected function createUserProfileFiol()
 
    {
        $this->_userProfile->attributes = $this->attributes;
        $this->_userProfile->id = $this->_user->id;
        if($this->_userProfile->save())
        {
            // create parainage
            $parrain = new Parrainage();
            $parrain->memberFiolId = $this->_user->id;
            $parrain->memberParrainId = \Yii::$app->user->id;
            $parrain->save(false) ;
            return true;
        }else{
            return  $this->_userProfile->errors;
        }        
        $this->_user->delete();        
        throw new ServerErrorHttpException(Yii::t('app', self::UNKNOW_ERROR));;  
    }
    protected function sendWelcomeMail()
    {
        if ($this->_user == NULL)
            return false;
        
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'welcome';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];
        $model->subject = Yii::t('app', 'Welcome to {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers1($this->_user, $viewName);
    }
    
    protected function login()
    {
        if ($this->_user == null)
            return false;
         
        $loginForm = new LoginForm();
        $loginForm->setUser($this->_user);
        
        return $loginForm->login(false);              
    }
    
}

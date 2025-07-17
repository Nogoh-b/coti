<?php

namespace app\modules\v1\modules\account\models;

use app\components\DateManager;
use app\components\ImageManager;
use app\components\StringManager;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\association\models\Associations;
use Yii;

/**
 * This is the model class for table "user".
 *
 * @property string $id
 * @property string|null $email
 * @property string $role member-association-admin-enterprise
 * @property string $authToken
 * @property string $accessToken
 * @property string|null $password
 * @property string $createdAt
 * @property string $updatedAt 
 * @property integer $password_reset_token_number
 * @property string $password_reset_token
 * @property string|null $deletedAt
 * @property boolean $fiol
 *
 * @property Associations $association
 * @property Personne $personne
 */
class User extends \yii\db\ActiveRecord implements \yii\web\IdentityInterface
 {

    //---- USER STATUS
    const STATUS_DELETED = 0;
    const STATUS_ACTIVE = 10;

    //--- TYPE ACCOUNT

    const TYPE_ACCOUNT_PERSON = 'member';
    const TYPE_ACCOUNT_STRUCTURE = 'structure';
    const TYPE_ACCOUNT_TONTINE = 'tontine';
    const TYPE_ACCOUNT_SUB_STRUCTURE = 'sub_structure';
    const TYPE_ACCOUNT_ADMIN = 'admin_base_coti';
    const TYPE_ACCOUNT_ENTREPRISE = 'entreprise';
    const TYPE_ACCOUNT_SUPER_ADMIN = 'super_base_admin_coti';

    
    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';
    const PASSWORD_DEFAULT_ADRESS = 'mendocoti';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email', 'auth_key', 'password_hash', 'role'], 'required'],
            [['email'], 'email'],
            [['email','token'], 'unique'],
            [['email', 'password_hash', 'password_reset_token'], 'string', 'max' => 255],
            
           
            
            [['created_at', 'updated_at', 'status', 'role','password_reset_token_number'], 'integer'],
            ['role', 'in', 'range' => [self::TYPE_ACCOUNT_ADMIN, self::TYPE_ACCOUNT_SUPER_ADMIN, self::TYPE_ACCOUNT_STRUCTURE,self::TYPE_ACCOUNT_PERSON ]],
            ['status', 'in', 'range' => [self::STATUS_DELETED, self::STATUS_ACTIVE]],
            ['fiol', 'in', 'range' => [true,false]],

            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            
            [['last_connect'], 'safe'],
            
            [['auth_key'], 'string', 'max' => 32],
            
            [['access_token', 'expires_at','token'], 'string', 'max' => 255],
            [['access_token'], 'unique'],
            
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Email',
            'role' => 'Role',
            'authToken' => 'Auth Token',
            'accessToken' => 'Access Token',
            'password' => 'Password',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        
        $scenarios[self::SCENARIO_CREATE] = ['email', 'password_hash','role','fiol'];
        
        return $scenarios;
    }
    public function fields()
    {
        $fields = parent::fields();
       
        // remove fields that contain sensitive information
        unset($fields['password_hash'], $fields['status'],$fields['updated_at'], $fields['password_reset_token']);
        
        return $fields;
    }
 /**
     * @return |null
     * @author hugues cédric ngbwahugues@gmail.com
     * @copyright Mendolearn Ltd
     * @version v1.0.0
     */
    public function getImagesFormat($type)
    {
       $dataImage= $this->getImages($type)->one();
       return ImageManager::ImagesFormatModel($dataImage);
    }
     /**
     * @return \yii\db\ActiveQuery
     */
    public function getImages($type)
    {
        return $this->hasMany(Image::className(), ['user_id' => 'id'])->where(['type'=>$type,'status'=>Image::PROFILE_IMAGE_LOGO_OK,'profile'=>Image::PROFILE_IMAGE_USER])->orderBy('created_at DESC');
    }
    /**
     * Finds an identity by the given ID.
     *
     * @param string|int $id the ID to be looked for
     * @return IdentityInterface|null the identity object that matches the given ID.
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * Finds an identity by the given token.
     *
     * @param string $token the token to be looked for
     * @return IdentityInterface|null the identity object that matches the given token.
     */
    /*public static function findIdentityByAccessToken($token, $type = null)
    {
        $user = static::findOne([
            'access_token' => $token
        ]);
        
        if ($user ) 
        {
            if ($user->expires_at < time()) 
            {
                return false;
            }
        
            $user->updateLastConnect();
            return $user;
        }
        
        return null;
    }*/
    static function findIdentityByAccessToken($token, $type = null)
    {
        $accessToken = AccessToken::findOne([
            'token' => $token,
            'status'=>User::STATUS_ACTIVE
        ]);

        if ($accessToken )
        {
            if ($accessToken->expires_at < time())
            {
                // refresh accessToken if Target Argent it is the same
                return false;
            }

            //$this->updateLastConnect();
            $accessToken->updated_at=DateManager::dateNowDateTime();
            $accessToken->save(false);
            return $accessToken->user;
        }

        return false;
    }

    
    /**
     * 
     * @param type $email
     * @return type
     */
    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email, 'status' => self::STATUS_ACTIVE]);
    }
    public static function findByEmailDesable($email)
    {
        return static::findOne(['email' =>$email, 'status' => self::STATUS_DELETED]);
    }
    
    public static function findByAuthToken($token)
    {
        return static::findOne(['auth_key' => $token, 'status' => self::STATUS_ACTIVE]);
    }
   
    
    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        /*if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }
        */
        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    public static function findByPasswordResetTokenNumber($token)
    {
        /*if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }
        */
        return static::findOne([
            'password_reset_token_number' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }
    public static function findByLoginTokenNumber($token)
    {
        return static::findOne([
            'login_token_number' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }
    /**
     * @return int|string current user ID
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return string current user auth key
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * @param string $authKey
     * @return bool if auth key is valid for current user
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }
 
    /**
     * 
     */
    public function createAccesstoken()
    {
        $this->access_token = md5(uniqid());
        $this->expires_at = time() + \Yii::$app->params['accessTokenDeadlines'];        
    }
    
    /**
     * 
     * @return int|false
     */
    public function unsetAccesstoken()
    {
        $this->access_token = NULL;
        $this->expires_at = NULL;
        
        return $this->save(false) ;
    }

    /**
     *
     * @author hugues cédric ngbwahugues@gmail.com
     * @copyright Mendolearn Ltd
     * @version v1.0.0
     */
    public function updateLastConnect()
    {
        $this->last_connect = DateManager::dateNowDateTime();
        $this->expires_at = time() + \Yii::$app->params['accessTokenDeadlines'];    
        $this->save(false);
    }

    
    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }
    public function refreshAuthKey()
    {
        return Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }
       /**
     * Generates new password reset token
     */
    public function generatePasswordResetTokenNumber()
    {
      
       do {
            $number = StringManager::generateNumberRand(5);
       } while (User::findByPasswordResetTokenNumber($number)!= null);
       $this->password_reset_token_number = $number ;
    }
    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
        $this->password_reset_token_number = null;
    }
    

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->getSecurity()->validatePassword($password, $this->password_hash);
    }
    
    /**
     * 
     * @param type $email
     * @return type
     */
    public function validateEmail($email)
    {
        return $this->email===$email;
    }

    
    
    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->getSecurity()->generatePasswordHash($password);
    }
    /**
     * 
     * @param type $email
     */
    public function setEmail($email)
    {
        $this->email = $email;
    }
   

    /**
     * @param $logo
     */
    public function setLogo($logo)
    {
        $this->logo = $logo;
    }

    /**
     * @param $lang
     */
    public function setLangue($lang)
    {
        Yii::$app->language=$lang;
    }

    /**
     * Gets query for [[Associations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociation()
    {
        return $this->hasOne(Associations::class, ['id' => 'id']);
    }

    /**
     * Gets query for [[Personnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPersonne()
    {
        return $this->hasOne(Personne::class, ['id' => 'id']);
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->created_at = DateManager::dateNowDateTime();
          
            $this->updated_at = DateManager::dateNowDateTime();      
        }else{
            $this->updated_at = DateManager::dateNowDateTime();
        }

        return true;
    }
}

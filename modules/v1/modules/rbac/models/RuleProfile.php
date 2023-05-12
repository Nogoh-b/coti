<?php

namespace app\modules\v1\modules\rbac\models;

use app\components\DateManager;
use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\actors\models\Actor;
use app\modules\v1\modules\contacts\models\ContactProfile;
use Yii;

/**
 * This is the model class for table "rule_profile".
 *
 * @property int $id
 * @property int $createdBy
 * @property int $received_id
 * @property int $profile_id
 * @property int $status 0, 1
 * @property string $profile_type institution, club
 * @property string $rule_type admin , edit, moderator
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Actor $received
 * @property Actor $createdBy0
 */
class RuleProfile extends \yii\db\ActiveRecord
{

    const TYPE_RULE_ADMIN = 'admin';
    const TYPE_RULE_EDIT = 'edit';
    const STATUS_CURRENT = 1;
    const STATUS_LEAVED = 0;
    const SCENARIO_UPDATE = 'update';


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rule_profile';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['received_id', 'profile_id', 'profile_type', 'rule_type'], 'required'],
            [['rule_type'], 'required','on'=>self::SCENARIO_UPDATE],
            [['createdBy', 'received_id', 'profile_id'], 'integer'],
            [['created_at', 'updted_at'], 'safe'],
            [['rule_type'], 'in','range'=>[self::TYPE_RULE_ADMIN,self::TYPE_RULE_EDIT],'message'=>'Type Rule is invalid, must be between '.self::TYPE_RULE_ADMIN .' and '.self::TYPE_RULE_EDIT],
            [['status'], 'in','range'=>[self::STATUS_CURRENT,self::STATUS_LEAVED]],
            [['profile_type'], 'in','range'=>[User::TYPE_ACCOUNT_PERSON,User::TYPE_ACCOUNT_ASSOC],'message'=>'Type Profile is invalid, must be between '.ContactProfile::TYPE_PROFILE_INSTITUTION .' and '.ContactProfile::TYPE_PROFILE_CLUB],
            [['received_id', 'profile_id','profile_type'], 'unique', 'targetAttribute' => ['received_id', 'profile_id','profile_type']],
            [['received_id'], 'exist', 'skipOnError' => true, 'targetClass' => Actor::className(), 'targetAttribute' => ['received_id' => 'id']],
            [['createdBy'], 'exist', 'skipOnError' => true, 'targetClass' => Actor::className(), 'targetAttribute' => ['createdBy' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'createdBy' => 'Created By',
            'received_id' => 'Received ID',
            'profile_id' => 'Profile ID',
            'profile_type' => 'Type Profile',
            'rule_type' => 'Type Rule',
            'status' => 'status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_UPDATE] = ['rule_type'];
        return $scenarios;
    }

    public function fields()
    {
        $fields = parent::fields();
        $fields['received_id']= function(){
            return (integer)$this->received_id;
        };
        $fields['profile_id']= function(){
            return (integer)$this->profile_id;
        };
        return $fields;
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReceived()
    {
        return $this->hasOne(Actor::className(), ['id' => 'received_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy0()
    {
        return $this->hasOne(Actor::className(), ['id' => 'createdBy']);
    }

    /**
     * @param $user_id
     * @param $profile_id
     * @param string $profile_type
     * @param string $rule
     * @return RuleProfile|null Cette méthode permet de vérifier si une personne a les droits d'éditer ou administrer dans un profile
     * @author ngbwahugues@gmail.com
     * @copyright  Mendolearn
     */
    public static function ifrule($user_id,$profile_id,$profile_type='institution',$rule='edit'){
        return self::find()->andWhere([
                'received_id'=>$user_id,
                'profile_id'=>$profile_id,
                'profile_type'=>$profile_type,
                'status'=>self::STATUS_CURRENT
            ])->andWhere([
                'or',
                ['rule_type'=>$rule],
                ['rule_type'=>RuleProfile::TYPE_RULE_ADMIN],
            ])->one();
    }

    /**
     * @param $user_id
     * @param $profile_id
     * @param $profile_type
     * @return bool
     */
    public static function saveRule($user_id,$profile_id,$profile_type){
        if (!self::ifrule($user_id,$profile_id,$profile_type)) {
            $model = self::findOne([
                'received_id' => $user_id,
                'profile_id' => $profile_id,
                'profile_type' => $profile_type
            ]);
            $model = new self();
            $model->rule_type = self::TYPE_RULE_ADMIN;
            $model->profile_type = $profile_type;
            $model->profile_id = $profile_id;
            $model->received_id = $user_id;
            return $model->save(false);
        }
        return  false;
    }
    /**
     * @param $user_id
     * @param $profile_id
     * @param $profile_type
     * @return bool
     */
    public static function DisableRule($user_id,$profile_id,$profile_type){

        if (self::ifrule($user_id,$profile_id,$profile_type)){
            $model = self::findOne([
                'received_id'=>$user_id,
                'profile_id'=>$profile_id,
                'profile_type'=>$profile_type
            ]);
            $model->status = self::STATUS_LEAVED;
            return $model->save(false);
        }
        return false;
    }
    /**
     * @param bool $insert
     * @return bool
     */
    public function beforeSave($insert)
    {
         parent::beforeSave($insert); // TODO: Change the autogenerated stub
        if($this->isNewRecord){
            $this->createdBy = Yii::$app->user->id;
            $this->created_at = DateManager::dateNowDateTime();
            $this->updated_at = DateManager::dateNowDateTime();
        }else{
            $this->updated_at = DateManager::dateNowDateTime();
            $this->scenario = self::SCENARIO_UPDATE;
        }
        return true;
    }
}

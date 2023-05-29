<?php

namespace app\modules\v1\modules\member\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "parrainage".
 *
 * @property int $memberParrainId
 * @property int $memberFiolId
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $memberFiol
 * @property Personne $memberParrain
 */
class Parrainage extends \yii\db\ActiveRecord
{
    const STATUS_DESACTIVED=0;
    const STATUS_VALIDATE=1;
    CONST SCENARIO_ADD_PARRAIN= "parrain";
    const SCENARIO_SIGNUP_MEMBER = "member";
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parrainage';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberFiolId'], 'required', 'on' =>self::SCENARIO_ADD_PARRAIN],
            [['email', 'password', 'name', 'first_name', 'birth_day', 'gender'], 'required', 'on' => self::SCENARIO_SIGNUP_MEMBER],
            [['memberParrainId', 'memberFiolId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['memberFiolId'], 'unique'],
            ['status', 'in', 'range' => [self::STATUS_DESACTIVED, self::STATUS_VALIDATE]],
            [['memberParrainId', 'memberFiolId'], 'unique', 'targetAttribute' => ['memberParrainId', 'memberFiolId'],"message"=>"Vous êtes déjà parrain de ce membre"],
            [['memberFiolId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberFiolId' => 'id']],
            [['memberParrainId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberParrainId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberParrainId' => 'Member Parrain ID',
            'memberFiolId' => 'Member Fiol ID',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[MemberFiol]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberFiol()
    {
        return $this->hasOne(Personne::class, ['id' => 'memberFiolId']);
    }

    /**
     * Gets query for [[MemberParrain]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberParrain()
    {
        return $this->hasOne(Personne::class, ['id' => 'memberParrainId']);
    }
    static function ifFiol($parain, $fiol){
        return self::findOne(['memberParrainId'=>$parain,'memberFiolId'=>$fiol]) != NULL ? true : false ;
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            
            $this->updatedAt = DateManager::dateNowDateTime();

        }

        return true;
    }
}

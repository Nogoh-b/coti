<?php

namespace app\modules\v1\modules\personne\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "personne".
 *
 * @property int $id
 * @property string|null $birth_day
 * @property string|null $name
 * @property string|null $birth_day
 * @property string|null $gender
 * @property string|null $residence
 * @property string|null $phone1
 * @property string|null $phone2
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property AssociationMembers[] $associationMembers
 * @property Associations[] $associations
 * @property User $id0
 * @property PayerTontine[] $payerTontines
 * @property Tontines[] $tontines
 */
class Personne extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'personne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['birth_day', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['first_name', 'name', 'gender', 'residence', 'phone1', 'phone2'], 'string', 'max' => 255],
            [['id'], 'unique'],
            [['id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'firstName' => 'First Name',
            'secondName' => 'Second Name',
            'bornDay' => 'Born Day',
            'gender' => 'Gender',
            'residence' => 'Residence',
            'phone1' => 'Phone1',
            'phone2' => 'Phone2',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[AssociationMembers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociationMembers()
    {
        return $this->hasMany(AssociationMembers::class, ['memberId' => 'id']);
    }

    /**
     * Gets query for [[Associations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociations()
    {
        return $this->hasMany(Associations::class, ['id' => 'associationId'])->viaTable('association_members', ['memberId' => 'id']);
    }

    /**
     * Gets query for [[Id0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getId0()
    {
        return $this->hasOne(User::class, ['id' => 'id']);
    }

    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontines()
    {
        return $this->hasMany(PayerTontine::class, ['memberId' => 'id']);
    }

    /**
     * Gets query for [[Tontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontines()
    {
        return $this->hasMany(Tontines::class, ['id' => 'tontineId'])->viaTable('payer_tontine', ['memberId' => 'id']);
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

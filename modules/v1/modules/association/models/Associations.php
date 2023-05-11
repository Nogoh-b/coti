<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "associations".
 *
 * @property int $id
 * @property int|null $districtId
 * @property string|null $name
 * @property string|null $description
 * @property string|null $code
 * @property string|null $phone1
 * @property string|null $phone2
 * @property string|null $logo
 * @property string $status 0= pendding
 1= valide
 2= desactived
 * @property string|null $dateValidation
 * @property string $createdAt
 * @property string $updatedAt
 * @property string|null $deletedAt
 *
 * @property AssociationDocuments[] $associationDocuments
 * @property AssociationMembers[] $associationMembers
 * @property Districts $district
 * @property Documents[] $documents
 * @property User $id0
 * @property Personne[] $members
 */
class Associations extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'associations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'districtId', 'name'], 'required'],
            [['id', 'districtId'], 'integer'],
            [['description', 'status'], 'string'],
            [['dateValidation', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['name', 'code', 'phone1', 'phone2', 'logo'], 'string', 'max' => 255],
            [['id'], 'unique'],
            [['districtId'], 'exist', 'skipOnError' => true, 'targetClass' => Districts::class, 'targetAttribute' => ['districtId' => 'id']],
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
            'districtId' => 'District ID',
            'name' => 'Name',
            'description' => 'Description',
            'code' => 'Code',
            'phone1' => 'Phone1',
            'phone2' => 'Phone2',
            'logo' => 'Logo',
            'status' => 'Status',
            'dateValidation' => 'Date Validation',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[AssociationDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociationDocuments()
    {
        return $this->hasMany(AssociationDocuments::class, ['associationId' => 'id']);
    }

    /**
     * Gets query for [[AssociationMembers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociationMembers()
    {
        return $this->hasMany(AssociationMembers::class, ['associationId' => 'id']);
    }

    /**
     * Gets query for [[District]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDistrict()
    {
        return $this->hasOne(Districts::class, ['id' => 'districtId']);
    }

    /**
     * Gets query for [[Documents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocuments()
    {
        return $this->hasMany(Documents::class, ['id' => 'documentId'])->viaTable('association_documents', ['associationId' => 'id']);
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
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members', ['associationId' => 'id']);
    }

    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $this->status = 0;
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}

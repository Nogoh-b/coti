<?php

namespace app\modules\v1\modules\association\models;

use Yii;

use app\components\DateManager;

/**
 * This is the model class for table "category".
 *
 * @property int $id
 * @property int $associationId
 * @property string $name
 * @property string $code
 * @property string $description
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property Associations $association
 * @property Projets[] $projets
 */
class Category extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['associationId', 'name', 'code'], 'required'],
            [['associationId'], 'integer'],
            [['description'], 'string'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 30],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'associationId' => 'Association ID',
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociation()
    {
        return $this->hasOne(Associations::class, ['id' => 'associationId']);
    }

    /**
     * Gets query for [[Projets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjets()
    {
        return $this->hasMany(Tontines::class, ['categoryId' => 'id'])->where(['status'=>Tontines::STATUS_VALIDATE]);
    }
    public function beforeSave($insert)
    {
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}

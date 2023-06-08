<?php

namespace app\modules\v1\modules\admin\models;

use Yii;

use app\components\DateManager;

/**
 * This is the model class for table "documents".
 *
 * @property int $id
 * @property string|null $description
 * @property string|null $name
 * @property string|null $code
 * @property string $createdAt
 * @property string $updatedAt
 * @property string|null $deletedAt
 *
 * @property AssociationDocuments[] $associationDocuments
 * @property Associations[] $associations
 */
class Documents extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documents';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'code'], 'required'],
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['description', 'name', 'code'], 'string', 'max' => 255],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        unset(
            $fields['deletedAt'],
            $fields['updatedAt']
        );
        return $fields +[
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'description' => 'Description',
            'name' => 'Name',
            'code' => 'Code',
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
        return $this->hasMany(AssociationDocuments::class, ['documentId' => 'id']);
    }

    /**
     * Gets query for [[Associations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociations()
    {
        return $this->hasMany(Associations::class, ['id' => 'associationId'])->viaTable('association_documents', ['documentId' => 'id']);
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

<?php

namespace app\modules\v1\modules\association\models;

use Yii;

/**
 * This is the model class for table "association_documents".
 *
 * @property int $documentId
 * @property int $associationId
 * @property string $file
 * @property string $status
 * @property string $createdAt
 * @property string $updatedAt
 * @property string|null $deletedAt
 *
 * @property Associations $association
 * @property Documents $document
 */
class AssociationDocuments extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'association_documents';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['documentId', 'associationId', 'file', 'createdAt', 'updatedAt'], 'required'],
            [['documentId', 'associationId'], 'integer'],
            [['status'], 'string'],
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['file'], 'string', 'max' => 255],
            [['documentId', 'associationId'], 'unique', 'targetAttribute' => ['documentId', 'associationId']],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
            [['documentId'], 'exist', 'skipOnError' => true, 'targetClass' => Documents::class, 'targetAttribute' => ['documentId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'documentId' => 'Document ID',
            'associationId' => 'Association ID',
            'file' => 'File',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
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
     * Gets query for [[Document]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocument()
    {
        return $this->hasOne(Documents::class, ['id' => 'documentId']);
    }
}

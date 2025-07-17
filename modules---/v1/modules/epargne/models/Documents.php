<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "documents".
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property AssociationDocuments[] $associationDocuments
 * @property Associations[] $associations
 * @property CategoryDocument[] $categoryDocuments
 * @property DocumentCategoryDocument[] $documentCategoryDocuments
 * @property DocumentEpargne[] $documentEpargnes
 * @property DocumentKyc[] $documentKycs
 * @property Personne[] $members
 * @property Personne[] $members0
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
            [['name', 'code', 'createdAt'], 'required'],
            [['description'], 'string'],
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['name', 'code'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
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

    /**
     * Gets query for [[CategoryDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoryDocuments()
    {
        return $this->hasMany(CategoryDocument::class, ['id' => 'categoryDocumentId'])->viaTable('document_category_document', ['documentId' => 'id']);
    }

    /**
     * Gets query for [[DocumentCategoryDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentCategoryDocuments()
    {
        return $this->hasMany(DocumentCategoryDocument::class, ['documentId' => 'id']);
    }

    /**
     * Gets query for [[DocumentEpargnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentEpargnes()
    {
        return $this->hasMany(DocumentEpargne::class, ['documentId' => 'id']);
    }

    /**
     * Gets query for [[DocumentKycs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentKycs()
    {
        return $this->hasMany(DocumentKyc::class, ['documentId' => 'id']);
    }

    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('document_epargne', ['documentId' => 'id']);
    }

    /**
     * Gets query for [[Members0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers0()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('document_kyc', ['documentId' => 'id']);
    }
}

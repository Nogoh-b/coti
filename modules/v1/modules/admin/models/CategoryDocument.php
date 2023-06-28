<?php

namespace app\modules\v1\modules\admin\models;

use Yii;

/**
 * This is the model class for table "category_document".
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property DocumentCategoryDocument[] $documentCategoryDocuments
 * @property Documents[] $documents
 */
class CategoryDocument extends \yii\db\ActiveRecord
{
    const CATEGORY_DOCUMENT_ASSOCIATION = "association";
    const CATEGORY_DOCUMENT_ENTERPRISE = "entreprise";
    const CATEGORY_DOCUMENT_EPARGNE = "epargne";
    const CATEGORY_DOCUMENT_COOPERATIVE = "cooperative";
    const CATEGORY_DOCUMENT_ECOLE = "ecole";
    const CATEGORY_DOCUMENT_INSTITUT = "institut";
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category_document';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'code', 'createdAt'], 'required'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 20],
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
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[DocumentCategoryDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentCategoryDocuments()
    {
        return $this->hasMany(DocumentCategoryDocument::class, ['typeDocumentId' => 'id']);
    }

    /**
     * Gets query for [[Documents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocuments($category)
    {
        return $this->hasMany(Documents::class, ['id' => 'documentId'])->viaTable('document_category_document', ['typeDocumentId' => 'id'],function($query) {
                                                                                                $query->andOnCondition(['categoryDocumentId' =>$category]);
                                                                                            });
    }
}

<?php

namespace app\modules\v1\modules\admin\models;

use Yii;

/**
 * This is the model class for table "document_category_document".
 *
 * @property int $categoryDocumentId
 * @property int $documentId
 * @property string $createdAt
 *
 * @property CategoryDocument $categoryDocument
 * @property Documents $document
 */
class DocumentCategoryDocument extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'document_category_document';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['categoryDocumentId', 'documentId', 'createdAt'], 'required'],
            [['categoryDocumentId', 'documentId'], 'integer'],
            [['createdAt'], 'safe'],
            [['categoryDocumentId', 'documentId'], 'unique', 'targetAttribute' => ['categoryDocumentId', 'documentId']],
            [['categoryDocumentId'], 'exist', 'skipOnError' => true, 'targetClass' => CategoryDocument::class, 'targetAttribute' => ['categoryDocumentId' => 'id']],
            [['documentId'], 'exist', 'skipOnError' => true, 'targetClass' => Documents::class, 'targetAttribute' => ['documentId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'categoryDocumentId' => 'Category Document ID',
            'documentId' => 'Document ID',
            'createdAt' => 'Created At',
        ];
    }

    /**
     * Gets query for [[CategoryDocument]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoryDocument()
    {
        return $this->hasOne(CategoryDocument::class, ['id' => 'categoryDocumentId']);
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

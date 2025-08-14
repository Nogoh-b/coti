<?php

namespace app\modules\v2\modules\admin\models;

use Yii;

/**
 * This is the model class for table "category_document".
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $type
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property DocumentCategoryDocument[] $documentCategoryDocuments
 * @property Associations[] $associations
 * @property Documents[] $documents
 */
class CategoryDocument extends \yii\db\ActiveRecord
{
    const CATEGORY_DOCUMENT_ASSOCIATION = "association";
    const CATEGORY_DOCUMENT_ENTERPRISE = "business";
    const CATEGORY_DOCUMENT_FINANCE = "finance";
    const CATEGORY_DOCUMENT_COOPERATIVE = "cooperative";
    const CATEGORY_DOCUMENT_ECOLE = "education";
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
            [['name', 'code','type', 'createdAt'], 'required'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name','type'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 20],
            [['type'], 'unique'],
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
     * Gets query for [[Associations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociations()
    {
        return $this->hasMany(Associations::class, ['catgoryDocumentId' => 'id']);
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
        return $this->hasMany(Documents::class, ['id' => 'documentId'])->viaTable('document_category_document', ['categoryDocumentId' => 'id'],function($query)use($category) {
                                                                                                $query->andOnCondition(['categoryDocumentId' =>$category]);
                                                                                            });
    }
    static function getByType($type){
        return self::findOne(['type'=>$type]);  
    }
}

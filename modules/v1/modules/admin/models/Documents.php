<?php

namespace app\modules\v1\modules\admin\models;

use app\components\DateManager;
use Yii;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\AssociationDocuments;

/**
 * This is the model class for table "documents".
 *
 * @property int $id
 * @property string|null $description
 * @property string $name
 * @property string $code
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property AssociationDocuments[] $associationDocuments
 * @property Associations[] $associations
 * @property CategoryDocument[] $categoryDocuments
 * @property DocumentCategoryDocument[] $documentCategoryDocuments
 * @property DocumentEpargne[] $documentEpargnes
 * @property Personne[] $members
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
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['description', 'name', 'code'], 'string', 'max' => 255],
        ];
    }
    public function fields() {

        $fields=parent::fields();

        unset(
            $fields['deletedAt'],
            $fields['updatedAt'],
        );
        return $fields +[
                'document'=>function($model){
                    $associationDocument = AssociationDocuments::findByDocumentStructure(Yii::$app->user->id,$model->id);
                    if($associationDocument != NULL){
                        return [
                            'Base'=> Yii::getAlias('@PathFilesOutSend'),
                            'Partial' =>Yii::getAlias('@PathDocsEnterprise'),
                            'file'=>$associationDocument->file,
                            'status'=>(integer)$associationDocument->status
                        ] ;
                    }else{
                        return null ;
                    }
                }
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
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('document_epargne', ['documentId' => 'id']);
    }
    
    static function findById($id){
        return self::findOne(['id'=>$id]);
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

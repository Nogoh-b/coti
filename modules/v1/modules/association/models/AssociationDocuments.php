<?php

namespace app\modules\v1\modules\association\models;

use Yii;
use app\components\DateManager;
use app\components\StringManager;
use app\modules\v1\modules\admin\models\Documents;
use app\modules\v1\components\Filemanager;

/**
 * This is the model class for table "association_documents".
 *
 * @property int $documentId
 * @property int $associationId
 * @property string $file
 * @property string|null $file_type
 * @property int|null $file_size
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
            [['documentId', 'associationId'], 'required'],
            [['documentId', 'associationId', 'file_size'], 'integer'],
            [['status'], 'integer','max' => 1],
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['file'], 'string', 'max' => 255],
            [['file_type'], 'string', 'max' => 20],
            [['documentId', 'associationId'], 'unique', 'targetAttribute' => ['documentId', 'associationId']],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
            [['documentId'], 'exist', 'skipOnError' => true, 'targetClass' => Documents::class, 'targetAttribute' => ['documentId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        unset(
            $fields['documentId'],
            $fields['associationId'],
            $fields['updatedAt'],
            $fields['deletedAt'],
            $fields['status'],
        );
        return $fields +[
            'document'=>function ($model) {
                return $model->document ;
            },
            'enterprise'=>function ($model) {
                return $model->association ;
            },
            'status'=>function ($model) {
                return $model->status ? true : false ;
            }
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
        $data = $this->hasOne(Associations::class, ['id' => 'associationId'])->one();
        return ["id"=>$data->id, "name"=>$data->name] ;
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
    
    static function findByDocumentStructure($structure,$document){
        return self::findOne(['associationId'=>$structure, 'documentId'=>$document]);
    }

    
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $document = Documents::findById($this->documentId);
            if($data=Filemanager::UploadSimpleFile(
                Yii::getAlias('@PathFiles'),
                Yii::getAlias('@PathDocsEnterprise'),
                Yii::getAlias('@PathLogo'),
                'file',
                $document->code.'-'.Yii::$app->user->identity->association->name .'-'.StringManager::setToken()
            )){
                    $this->file = $data['name'];
                    $this->file_type = $data['file_type'];
                    $this->file_size = $data['file_size'];
                    $this->createdAt = DateManager::dateNowDateTime();

                    return true;
            }else{
                return true ;
            }
            
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
    
}

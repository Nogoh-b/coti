<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;
use app\modules\v1\components\Filemanager;
use app\components\DateManager;
use app\components\StringManager;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\admin\models\Documents;

/**
 * This is the model class for table "document_epargne".
 *
 * @property int $memberId
 * @property int $documentId
 * @property string $file
 * @property string $file_type
 * @property int $file_size
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Documents $document
 * @property Personne $member
 */
class DocumentEpargne extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'document_epargne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'documentId'], 'required'],
            [['memberId', 'documentId', 'file_size', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['file'], 'string', 'max' => 255],
            [['file_type'], 'string', 'max' => 10],
            [['memberId', 'documentId'], 'unique', 'targetAttribute' => ['memberId', 'documentId'], 'message'=>"Cette Combinaison du membre et le document existe déjà"],
            [['documentId'], 'exist', 'skipOnError' => true, 'targetClass' => Documents::class, 'targetAttribute' => ['documentId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        
        unset(
            $fields['associationId'],
            $fields['totalAmount'],
            $fields['visibility'],
            $fields['status'],
            $fields['allPeopleSee'],
            $fields['totalTarget'],
            $fields['tontineId'],
            $fields['image'],
        );
        return $fields +[
            'Url' =>function(){
                return [
                    'Base'=> Yii::getAlias('@PathFilesOutSend'),
                    'PartialPost' =>Yii::getAlias('@PathPost')
                ] ;
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'documentId' => 'Document ID',
            'file' => 'File',
            'file_type' => 'File Type',
            'file_size' => 'File Size',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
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

    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMember()
    {
        return $this->hasOne(Personne::class, ['id' => 'memberId']);
    }
    
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $document = Documents::findById($this->documentId);
            if($data=Filemanager::UploadSimpleFile(
                Yii::getAlias('@PathFiles'),
                Yii::getAlias('@PathDocsPerson'),
                'file',
                $document->code.'-'.Yii::$app->user->identity->personne->name .'-'.StringManager::setToken()
            )){
                    $this->file = $data['name'];
                    $this->file_type = $data['file_type'];
                    $this->file_size = $data['file_size'];
                    
                    $this->createdAt = DateManager::dateNowDateTime();

                    return true;
            }else{
                return false ;
            }
            
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}

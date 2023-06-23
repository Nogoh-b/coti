<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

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
            [['memberId', 'documentId', 'file', 'file_type', 'file_size', 'createdAt'], 'required'],
            [['memberId', 'documentId', 'file_size', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['file'], 'string', 'max' => 255],
            [['file_type'], 'string', 'max' => 10],
            [['memberId', 'documentId'], 'unique', 'targetAttribute' => ['memberId', 'documentId']],
            [['documentId'], 'exist', 'skipOnError' => true, 'targetClass' => Documents::class, 'targetAttribute' => ['documentId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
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
}

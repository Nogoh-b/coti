<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "document_kyc_saving_account".
 *
 * @property int $documentId
 * @property string|null $file
 * @property int|null $file_size
 * @property int|null $status
 * @property string|null $createdAt
 * @property string|null $updatedAt
 * @property int $epargne_account_id
 *
 * @property EpargneAccount $epargneAccount
 */
class DocumentKycSavingAccount extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'document_kyc_saving_account';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file', 'file_size', 'status', 'createdAt', 'updatedAt'], 'default', 'value' => null],
            [['documentId', 'epargne_account_id'], 'required'],
            [['documentId', 'file_size', 'status', 'epargne_account_id'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['file'], 'string', 'max' => 255],
            [['documentId'], 'unique'],
            [['epargne_account_id'], 'exist', 'skipOnError' => true, 'targetClass' => EpargneAccount::class, 'targetAttribute' => ['epargne_account_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'documentId' => 'Document ID',
            'file' => 'File',
            'file_size' => 'File Size',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'epargne_account_id' => 'Epargne Account ID',
        ];
    }

    /**
     * Gets query for [[EpargneAccount]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEpargneAccount()
    {
        return $this->hasOne(EpargneAccount::class, ['id' => 'epargne_account_id']);
    }

}

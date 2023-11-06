<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "data_bank_operator".
 *
 * @property int $id
 * @property int $memberId
 * @property int $bankOperatorId
 * @property int $bankNumber
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property BankOperator $bankOperator
 * @property Personne $member
 */
class DataBankOperator extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_bank_operator';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'memberId', 'bankOperatorId', 'bankNumber', 'createdAt'], 'required'],
            [['id', 'memberId', 'bankOperatorId', 'bankNumber', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['id'], 'unique'],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['bankOperatorId'], 'exist', 'skipOnError' => true, 'targetClass' => BankOperator::class, 'targetAttribute' => ['bankOperatorId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'memberId' => 'Member ID',
            'bankOperatorId' => 'Bank Operator ID',
            'bankNumber' => 'Bank Number',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[BankOperator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBankOperator()
    {
        return $this->hasOne(BankOperator::class, ['id' => 'bankOperatorId']);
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

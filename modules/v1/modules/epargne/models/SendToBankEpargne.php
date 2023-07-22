<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "send_to_bank_epargne".
 *
 * @property int $memberId
 * @property int $amount
 * @property int $transaction
 * @property string $dateStart
 * @property string $dateEnd
 * @property string $createdAt
 * @property int $bankNumber
 * @property string $bank
 * @property int $status
 * @property int $id
 *
 * @property Personne $member
 */
class SendToBankEpargne extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'send_to_bank_epargne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'amount', 'dateStart', 'dateEnd', 'createdAt', 'bankNumber', 'bank'], 'required'],
            [['memberId', 'amount','transaction','bankNumber', 'status'], 'integer'],
            [['dateStart', 'dateEnd', 'createdAt'], 'safe'],
            [['bank'], 'string', 'max' => 100],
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
            'amount' => 'Amount',
            'dateStart' => 'Date Start',
            'dateEnd' => 'Date End',
            'createdAt' => 'Created At',
            'bankNumber' => 'Bank Number',
            'bank' => 'Bank',
            'status' => 'Status',
            'id' => 'ID',
        ];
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

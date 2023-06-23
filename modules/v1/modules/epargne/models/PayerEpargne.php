<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "payer_epargne".
 *
 * @property int $id
 * @property int $memberId
 * @property int $amount
 * @property int $commission
 * @property string $payTokenProvider
 * @property string $provider OM, MOMO
 * @property string $paymentCode id du paiement cash
 * @property string $number
 * @property string|null $status 1= success 0= cancel
 * @property int $sendToBank
 * @property string|null $dateSendToBank
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property Personne $member
 */
class PayerEpargne extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payer_epargne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'amount', 'commission', 'payTokenProvider', 'provider', 'paymentCode', 'number', 'createdAt'], 'required'],
            [['memberId', 'amount', 'commission', 'sendToBank'], 'integer'],
            [['dateSendToBank', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['payTokenProvider', 'paymentCode', 'status'], 'string', 'max' => 255],
            [['provider', 'number'], 'string', 'max' => 100],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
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
            'amount' => 'Amount',
            'commission' => 'Commission',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'paymentCode' => 'Payment Code',
            'number' => 'Number',
            'status' => 'Status',
            'sendToBank' => 'Send To Bank',
            'dateSendToBank' => 'Date Send To Bank',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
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

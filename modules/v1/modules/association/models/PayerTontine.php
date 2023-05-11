<?php

namespace app\modules\v1\modules\association\models;

use Yii;

/**
 * This is the model class for table "payer_tontine".
 *
 * @property int $tontineId
 * @property int $memberId
 * @property int $amount
 * @property int $commission
 * @property string $payTokenProvider
 * @property string $provider OM, MOMO
 * @property string|null $paymentCode
 * @property string|null $status 1= success 0= cancel
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property Personne $member
 * @property Tontines $tontine
 */
class PayerTontine extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payer_tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId', 'memberId', 'amount', 'commission', 'payTokenProvider', 'provider', 'createdAt'], 'required'],
            [['tontineId', 'memberId', 'amount', 'commission'], 'integer'],
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['payTokenProvider', 'paymentCode', 'status'], 'string', 'max' => 255],
            [['provider'], 'string', 'max' => 100],
            [['tontineId', 'memberId'], 'unique', 'targetAttribute' => ['tontineId', 'memberId']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'tontineId' => 'Tontine ID',
            'memberId' => 'Member ID',
            'amount' => 'Amount',
            'commission' => 'Commission',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'paymentCode' => 'Payment Code',
            'status' => 'Status',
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

    /**
     * Gets query for [[Tontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontineId']);
    }
}

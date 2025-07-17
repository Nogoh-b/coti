<?php

namespace app\modules\v1\modules\flashs\models;

use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "payer_eflash".
 *
 * @property int $id
 * @property int $eflash_personne_id
 * @property int $author
 * @property string $commission
 * @property string $commissionCash
 * @property string|null $goldToken
 * @property int $gold
 * @property string $token
 * @property string $payTokenProvider
 * @property string $provider
 * @property string $paymentCode
 * @property int $amount
 * @property string $number
 * @property string $status
 * @property string|null $reference
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $author0
 * @property EflashPersonne $eflashPersonne
 */
class PayerEflash extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payer_eflash';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['eflash_personne_id', 'author', 'commission', 'commissionCash', 'token', 'payTokenProvider', 'provider', 'paymentCode', 'amount', 'number', 'status'], 'required'],
            [['eflash_personne_id', 'author', 'gold', 'amount'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['commission', 'commissionCash', 'goldToken', 'token', 'payTokenProvider', 'provider', 'paymentCode', 'number', 'status', 'reference'], 'string', 'max' => 45],
            [['author'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['author' => 'id']],
            [['eflash_personne_id'], 'exist', 'skipOnError' => true, 'targetClass' => EflashPersonne::class, 'targetAttribute' => ['eflash_personne_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'eflash_personne_id' => 'Eflash Personne ID',
            'author' => 'Author',
            'commission' => 'Commission',
            'commissionCash' => 'Commission Cash',
            'goldToken' => 'Gold Token',
            'gold' => 'Gold',
            'token' => 'Token',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'paymentCode' => 'Payment Code',
            'amount' => 'Amount',
            'number' => 'Number',
            'status' => 'Status',
            'reference' => 'Reference',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Author0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthor0()
    {
        return $this->hasOne(Personne::class, ['id' => 'author']);
    }

    /**
     * Gets query for [[EflashPersonne]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEflashPersonne()
    {
        return $this->hasOne(EflashPersonne::class, ['id' => 'eflash_personne_id']);
    }
}

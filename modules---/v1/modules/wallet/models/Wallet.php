<?php

namespace app\modules\v1\modules\wallet\models;

use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "wallet".
 *
 * @property string $id
 * @property int $memberId
 * @property int $soldePrimary
 * @property int $soldeSecondary
 * @property string|null $title
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property TransactionWallet[] $transactionWallets
 * @property WalletTransaction[] $walletTransactions
 */
class Wallet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'wallet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'memberId', 'soldePrimary', 'soldeSecondary', 'createdAt'], 'required'],
            [['memberId', 'soldePrimary', 'soldeSecondary'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['id'], 'string', 'max' => 255],
            [['title'], 'string', 'max' => 100],
            [['id'], 'unique'],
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
            'soldePrimary' => 'Solde Primary',
            'soldeSecondary' => 'Solde Secondary',
            'title' => 'Title',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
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
     * Gets query for [[TransactionWallets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionWallets()
    {
        return $this->hasMany(TransactionWallet::class, ['walletId' => 'id']);
    }
}

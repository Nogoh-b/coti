<?php

namespace app\modules\v1\modules\wallet\models;

use Yii;

/**
 * This is the model class for table "transaction_wallet".
 *
 * @property int $id
 * @property string|null $walletId
 * @property string|null $amount
 * @property string|null $paymentCode
 * @property string|null $number
 * @property string|null $status
 * @property string|null $title
 * @property int|null $transaction_type_wallet_id
 * @property int|null $fee
 * @property int|null $etat
 * @property string|null $category
 * @property int|null $personne_id
 * @property string|null $provider
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property Personne $personne
 * @property TransactionTypeWallet $transactionTypeWallet
 * @property Wallet $wallet
 */
class TransactionWallet extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_wallet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['walletId', 'amount', 'paymentCode', 'number', 'status', 'title', 'transaction_type_wallet_id', 'fee', 'etat', 'category', 'personne_id', 'provider'], 'default', 'value' => null],
            [['transaction_type_wallet_id', 'fee', 'etat', 'personne_id'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['walletId'], 'string', 'max' => 200],
            [['amount', 'status', 'category', 'provider'], 'string', 'max' => 45],
            [['paymentCode', 'number'], 'string', 'max' => 255],
            [['title'], 'string', 'max' => 50],
            [['personne_id'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['personne_id' => 'id']],
            [['transaction_type_wallet_id'], 'exist', 'skipOnError' => true, 'targetClass' => TransactionTypeWallet::class, 'targetAttribute' => ['transaction_type_wallet_id' => 'id']],
            [['walletId'], 'exist', 'skipOnError' => true, 'targetClass' => Wallet::class, 'targetAttribute' => ['walletId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'walletId' => 'Wallet ID',
            'amount' => 'Amount',
            'paymentCode' => 'Payment Code',
            'number' => 'Number',
            'status' => 'Status',
            'title' => 'Title',
            'transaction_type_wallet_id' => 'Transaction Type Wallet ID',
            'fee' => 'Fee',
            'etat' => 'Etat',
            'category' => 'Category',
            'personne_id' => 'Personne ID',
            'provider' => 'Provider',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Personne]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPersonne()
    {
        return $this->hasOne(Personne::class, ['id' => 'personne_id']);
    }

    /**
     * Gets query for [[TransactionTypeWallet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionTypeWallet()
    {
        return $this->hasOne(TransactionTypeWallet::class, ['id' => 'transaction_type_wallet_id']);
    }

    /**
     * Gets query for [[Wallet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWallet()
    {
        return $this->hasOne(Wallet::class, ['id' => 'walletId']);
    }

}

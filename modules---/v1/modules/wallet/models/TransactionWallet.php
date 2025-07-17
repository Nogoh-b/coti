<?php

namespace app\modules\v1\modules\wallet\models;

use Yii;

/**
 * This is the model class for table "transaction_wallet".
 *
 * @property int $id
 * @property string $walletId
 * @property string $amount
 * @property string $paymentCode
 * @property string $status
 * @property string $title Commission_primary Commission_secondary  Pay
 * @property int|null $personne_id
 * @property int $etat 0= bloqué, 1=actif
 * @property int $transaction_type_wallet_id
 * @property int|null $fee
 * @property string|null $number Number mobile money, number account finance, adresse wallet, id tontine 
 * @property string|null $provider OM,MOMO,EUMM,WALLET, TONTINE, MFINANCES
 * @property string|null $category Debit, credit 
 * @property string|null $createdAt
 * @property string|null $updatedAt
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
            [['walletId', 'amount', 'paymentCode', 'status', 'title', 'transaction_type_wallet_id'], 'required'],
            [['personne_id', 'etat', 'transaction_type_wallet_id', 'fee'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['walletId'], 'string', 'max' => 200],
            [['amount', 'status', 'number', 'provider', 'category'], 'string', 'max' => 45],
            [['paymentCode'], 'string', 'max' => 255],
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
            'status' => 'Status',
            'title' => 'Title',
            'personne_id' => 'Personne ID',
            'etat' => 'Etat',
            'transaction_type_wallet_id' => 'Transaction Type Wallet ID',
            'fee' => 'Fee',
            'number' => 'Number',
            'provider' => 'Provider',
            'category' => 'Category',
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

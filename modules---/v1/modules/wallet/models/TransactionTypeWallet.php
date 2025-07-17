<?php

namespace app\modules\v1\modules\wallet\models;

use Yii;

/**
 * This is the model class for table "transaction_type_wallet".
 *
 * @property int $id
 * @property string|null $name Recharge, send_to_mfinance, retrait, payer_tontine, receive_tontine, deposit_flash, receive_eflash, Pay_eflash, send_to_wallet, receive_from_wallet, receive_from_mfinance, receive_blocked_tontine
 * @property string|null $fee
 * @property int $category Debit, credit  
 * @property string|null $createdAt
 * @property string|null $updatedAt
 *
 * @property TransactionWallet[] $transactionWallets
 */
class TransactionTypeWallet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_type_wallet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category'], 'required'],
            [['category'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name', 'fee'], 'string', 'max' => 45],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'fee' => 'Fee',
            'category' => 'Category',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[TransactionWallets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionWallets()
    {
        return $this->hasMany(TransactionWallet::class, ['transaction_type_wallet_id' => 'id']);
    }
}

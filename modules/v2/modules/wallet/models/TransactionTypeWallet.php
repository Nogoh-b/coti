<?php

namespace app\modules\v2\modules\wallet\models;

use Yii;

/**
 * This is the model class for table "transaction_type_wallet".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $fee
 * @property int|null $category
 * @property string $createdAt
 * @property string $updatedAt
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
            [['name', 'fee', 'category'], 'default', 'value' => null],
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

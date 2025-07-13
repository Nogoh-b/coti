<?php

namespace app\modules\v2\modules\flash\models;

use Yii;

/**
 * This is the model class for table "eflash_personne".
 *
 * @property int $id
 * @property int|null $deposit_flash_id
 * @property int|null $personne_id
 * @property string|null $amountReceive
 * @property string|null $amountReturn
 * @property string|null $status
 * @property string|null $token
 * @property string|null $paymentCode
 * @property string|null $payTokenProvider
 * @property string|null $provider
 * @property int|null $data_bank_operator_id
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property DepositFlash $depositFlash
 * @property Personne $personne
 */
class EflashPersonne extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'eflash_personne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['deposit_flash_id', 'personne_id', 'amountReceive', 'amountReturn', 'status', 'token', 'paymentCode', 'payTokenProvider', 'provider', 'data_bank_operator_id'], 'default', 'value' => null],
            [['deposit_flash_id', 'personne_id', 'data_bank_operator_id'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['amountReceive', 'amountReturn', 'status'], 'string', 'max' => 45],
            [['token', 'paymentCode', 'payTokenProvider', 'provider'], 'string', 'max' => 255],
            [['deposit_flash_id'], 'exist', 'skipOnError' => true, 'targetClass' => DepositFlash::class, 'targetAttribute' => ['deposit_flash_id' => 'iddeposite_flash']],
            [['personne_id'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['personne_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'deposit_flash_id' => 'Deposit Flash ID',
            'personne_id' => 'Personne ID',
            'amountReceive' => 'Amount Receive',
            'amountReturn' => 'Amount Return',
            'status' => 'Status',
            'token' => 'Token',
            'paymentCode' => 'Payment Code',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'data_bank_operator_id' => 'Data Bank Operator ID',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[DepositFlash]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepositFlash()
    {
        return $this->hasOne(DepositFlash::class, ['iddeposite_flash' => 'deposit_flash_id']);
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

}

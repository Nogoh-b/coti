<?php

namespace app\modules\v1\modules\flashs\models;

use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "eflash_personne".
 *
 * @property int $id
 * @property int $deposit_flash_id
 * @property int $personne_id
 * @property string $amountReturn
 * @property string $status
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $amountReceive
 * @property string|null $token
 * @property string|null $paymentCode
 * @property string|null $nameReceive
 * @property string|null $payTokenProvider
 * @property string|null $provider
 * @property int $data_bank_operator_id
 *
 * @property DataBankOperator $dataBankOperator
 * @property DepositFlash $depositFlash
 * @property EflashPersonnePenalities[] $eflashPersonnePenalities
 * @property PayerEflash[] $payerEflashes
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
            [['deposit_flash_id', 'personne_id', 'amountReturn', 'status', 'data_bank_operator_id'], 'required'],
            [['deposit_flash_id', 'personne_id', 'data_bank_operator_id'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['amountReturn', 'status', 'amountReceive', 'token', 'paymentCode', 'nameReceive', 'payTokenProvider', 'provider'], 'string', 'max' => 45],
            [['deposit_flash_id'], 'exist', 'skipOnError' => true, 'targetClass' => DepositFlash::class, 'targetAttribute' => ['deposit_flash_id' => 'id']],
            [['personne_id'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['personne_id' => 'id']],
            [['data_bank_operator_id'], 'exist', 'skipOnError' => true, 'targetClass' => DataBankOperator::class, 'targetAttribute' => ['data_bank_operator_id' => 'id']],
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
            'amountReturn' => 'Amount Return',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'amountReceive' => 'Amount Receive',
            'token' => 'Token',
            'paymentCode' => 'Payment Code',
            'nameReceive' => 'Name Receive',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'data_bank_operator_id' => 'Data Bank Operator ID',
        ];
    }

    /**
     * Gets query for [[DataBankOperator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankOperator()
    {
        return $this->hasOne(DataBankOperator::class, ['id' => 'data_bank_operator_id']);
    }

    /**
     * Gets query for [[DepositFlash]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepositFlash()
    {
        return $this->hasOne(DepositFlash::class, ['id' => 'deposit_flash_id']);
    }

    /**
     * Gets query for [[EflashPersonnePenalities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEflashPersonnePenalities()
    {
        return $this->hasMany(EflashPersonnePenalities::class, ['eflash_personne_id' => 'id']);
    }

    /**
     * Gets query for [[PayerEflashes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerEflashes()
    {
        return $this->hasMany(PayerEflash::class, ['eflash_personne_id' => 'id']);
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

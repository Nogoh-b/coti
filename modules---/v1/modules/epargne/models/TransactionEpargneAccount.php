<?php

namespace app\modules\v1\modules\epargne\models;

use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "transaction_epargne_account".
 *
 * @property int $id
 * @property int|null $target_credit_debit_id Credit : Project, account Debit : wallet, account
 * @property int $amount
 * @property int $fee
 * @property string $payTokenProvider
 * @property string $provider OM, MOMO, cash
 * @property string $paymentCode id du paiement cash
 * @property string $number Number mobile money, number account finance, adresse wallet
 * @property string|null $status 1= success
 0= cancel
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 * @property string|null $type Debit, credit
 * @property string|null $etat 0= bloqué, 1=actif
 * @property string|null $gold
 * @property string|null $typeTarget_credit_debit Credit : Project, account Debit : wallet, account
 * @property int $personne_id
 * @property string|null $source_transaction Cash, online 
 *
 * @property Personne $personne
 */
class TransactionEpargneAccount extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_epargne_account';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['target_credit_debit_id', 'amount', 'fee', 'personne_id'], 'integer'],
            [['amount', 'fee', 'payTokenProvider', 'provider', 'paymentCode', 'number', 'createdAt', 'personne_id'], 'required'],
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['payTokenProvider', 'paymentCode', 'status'], 'string', 'max' => 255],
            [['provider', 'number'], 'string', 'max' => 100],
            [['type', 'etat', 'gold', 'typeTarget_credit_debit', 'source_transaction'], 'string', 'max' => 45],
            [['paymentCode'], 'unique'],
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
            'target_credit_debit_id' => 'Target Credit Debit ID',
            'amount' => 'Amount',
            'fee' => 'Fee',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'paymentCode' => 'Payment Code',
            'number' => 'Number',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
            'type' => 'Type',
            'etat' => 'Etat',
            'gold' => 'Gold',
            'typeTarget_credit_debit' => 'Type Target Credit Debit',
            'personne_id' => 'Personne ID',
            'source_transaction' => 'Source Transaction',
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
}

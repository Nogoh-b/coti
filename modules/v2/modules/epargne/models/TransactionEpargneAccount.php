<?php

namespace app\modules\v2\modules\epargne\models;
use app\modules\v2\modules\member\models\Personne;
use app\modules\v2\modules\epargne\models\EpargneAccount;
use Yii;

/**
 * This is the model class for table "transaction_epargne_account".
 *
 * @property int $id
 * @property int|null $target_credit_debit_id
 * @property int|null $amount
 * @property int|null $fee
 * @property string|null $type
 * @property string|null $etat
 * @property string|null $gold
 * @property string|null $payTokenProvider
 * @property string|null $provider
 * @property string|null $paymentCode
 * @property string|null $number
 * @property int|null $personne_id
 *
 * @property Personne $personne
 * @property EpargneAccount $targetCreditDebit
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
            [['target_credit_debit_id', 'amount', 'fee', 'type', 'etat', 'gold', 'payTokenProvider', 'provider', 'paymentCode', 'number', 'personne_id'], 'default', 'value' => null],
            [['target_credit_debit_id', 'amount', 'fee', 'personne_id'], 'integer'],
            [['type', 'etat', 'gold'], 'string', 'max' => 45],
            [['payTokenProvider', 'provider', 'paymentCode', 'number'], 'string', 'max' => 255],
            [['personne_id'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['personne_id' => 'id']],
            [['target_credit_debit_id'], 'exist', 'skipOnError' => true, 'targetClass' => EpargneAccount::class, 'targetAttribute' => ['target_credit_debit_id' => 'id']],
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
            'type' => 'Type',
            'etat' => 'Etat',
            'gold' => 'Gold',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'paymentCode' => 'Payment Code',
            'number' => 'Number',
            'personne_id' => 'Personne ID',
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
     * Gets query for [[TargetCreditDebit]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTargetCreditDebit()
    {
        return $this->hasOne(EpargneAccount::class, ['id' => 'target_credit_debit_id']);
    }

}

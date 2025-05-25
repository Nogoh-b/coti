<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "epargne_account".
 *
 * @property int $id
 * @property int $memberId
 * @property string|null $linkCodeCash
 * @property int $status
 * @property string|null $bankNumber
 * @property string|null $bank
 * @property int|null $bank_system_id
 * @property string|null $codeCustomer
 * @property string|null $type
 *
 * @property DocumentKycSavingAccount[] $documentKycSavingAccounts
 * @property Personne $member
 * @property ProjetEpargne[] $projetEpargnes
 * @property TransactionEpargneAccount[] $transactionEpargneAccounts
 */
class EpargneAccount extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'epargne_account';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['linkCodeCash', 'bankNumber', 'bank', 'bank_system_id', 'codeCustomer', 'type'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 1],
            [['memberId'], 'required'],
            [['memberId', 'status', 'bank_system_id'], 'integer'],
            [['linkCodeCash'], 'string', 'max' => 200],
            [['bankNumber', 'bank'], 'string', 'max' => 255],
            [['codeCustomer', 'type'], 'string', 'max' => 45],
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
            'linkCodeCash' => 'Link Code Cash',
            'status' => 'Status',
            'bankNumber' => 'Bank Number',
            'bank' => 'Bank',
            'bank_system_id' => 'Bank System ID',
            'codeCustomer' => 'Code Customer',
            'type' => 'Type',
        ];
    }

    /**
     * Gets query for [[DocumentKycSavingAccounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentKycSavingAccounts()
    {
        return $this->hasMany(DocumentKycSavingAccount::class, ['epargne_account_id' => 'id']);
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
     * Gets query for [[ProjetEpargnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetEpargnes()
    {
        return $this->hasMany(ProjetEpargne::class, ['epargne_accountId' => 'id']);
    }

    /**
     * Gets query for [[TransactionEpargneAccounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionEpargneAccounts()
    {
        return $this->hasMany(TransactionEpargneAccount::class, ['target_credit_debit_id' => 'id']);
    }

}

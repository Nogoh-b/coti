<?php

namespace app\modules\v1\modules\epargne\models;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\epargne\models\TransactionEpargneAccount;
use app\modules\v1\modules\epargne\models\ProjetEpargne;
use app\modules\v1\modules\epargne\models\BankSystem;
use app\modules\v1\modules\epargne\models\DocumentKycSavingAccount;

use Yii;
use yii\db\ActiveRecord;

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
 * @property BankSystem[] $bankSystem
 * @property TransactionEpargneAccount[] $transactionEpargneAccounts
 */
class EpargneAccount extends ActiveRecord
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
            [['memberId'], 'required'],
            [['memberId', 'status', 'bank_system_id'], 'integer'],
            [['status'], 'default', 'value' => 1],
            [['linkCodeCash'], 'string', 'max' => 200],
            [['bankNumber', 'bank'], 'string', 'max' => 255],
            [['codeCustomer', 'type'], 'string', 'max' => 45],
            [['endAt'], 'safe'],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'memberId'          => 'Member ID',
            'linkCodeCash'      => 'Link Code Cash',
            'status'            => 'Status',
            'bankNumber'        => 'Bank Number',
            'bank'              => 'Bank',
            'bank_system_id'    => 'Bank System ID',
            'codeCustomer'      => 'Code Customer',
            'type'              => 'Type',
        ];
    }

    /**
     * Default fields for API output, including related objects.
     *
     * @return array
     */
    public function fields()
    {
        $fields = parent::fields();
        $fields['member']   = 'member';
        $fields['bankSystem']   = 'bankSystem';
        $fields['projects'] = 'projetEpargnes';
        $fields['transactions'] = 'transactionEpargneAccounts';
        return $fields;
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

    public function getBankSystem()
    {
        return $this->hasOne(BankSystem::class, ['idbank_system' => 'bank_system_id']);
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

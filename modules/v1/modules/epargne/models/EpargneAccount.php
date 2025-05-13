<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "epargne_account".
 *
 * @property int $memberId
 * @property string|null $linkCodeCash
 * @property int $status Actif, blocked, pending 
 * @property string|null $bankNumber
 * @property string|null $bank
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property int $bank_system_id
 * @property string|null $codeCustomer
 * @property string|null $type Classique ou projet
 * @property int $id
 *
 * @property BankSystem $bankSystem
 * @property Personne $member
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
            [['memberId', 'createdAt', 'bank_system_id'], 'required'],
            [['memberId', 'status', 'bank_system_id'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['linkCodeCash'], 'string', 'max' => 200],
            [['bankNumber', 'bank'], 'string', 'max' => 100],
            [['codeCustomer', 'type'], 'string', 'max' => 45],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['bank_system_id'], 'exist', 'skipOnError' => true, 'targetClass' => BankSystem::class, 'targetAttribute' => ['bank_system_id' => 'idbank_system']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'linkCodeCash' => 'Link Code Cash',
            'status' => 'Status',
            'bankNumber' => 'Bank Number',
            'bank' => 'Bank',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'bank_system_id' => 'Bank System ID',
            'codeCustomer' => 'Code Customer',
            'type' => 'Type',
            'id' => 'ID',
        ];
    }

    /**
     * Gets query for [[BankSystem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBankSystem()
    {
        return $this->hasOne(BankSystem::class, ['idbank_system' => 'bank_system_id']);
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
}
